<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ScholarshipAdmissionSetting;
use App\Models\Category;
use App\Models\ClassLevel;
use App\Models\ScholarshipAdmissionSettingAwardType;

class ScholarshipController extends Controller
{
    public function addScholarshpSetUp(Request $request)
    {
        $validatedData = $request->validate([
            'year' => 'required|string',
            'categories' => 'required|array',
            'categories.*.name' => 'required|string',
            'categories.*.amount' => 'required|string',
            'categories.*.status' => 'required|string|in:active,inactive',
            'categories.*.levels' => 'required|array',
            'categories.*.levels.*' => 'required|string',
            'awardTypeIds' => 'required|array',
            'awardTypeIds.*' => 'required|integer|exists:award_types,id',
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            return DB::transaction(function () use ($validatedData) {

                // 🔹 Check if the year already exists
                $existingYear = ScholarshipAdmissionSetting::where('name', $validatedData['year'])->first();
                if ($existingYear) {
                    return response()->json([
                        'message' => "The scholarship setup for year '{$validatedData['year']}' already exists.",
                    ], 422);
                }

                // 🔹 If the new one is 'active', set all existing to 'inactive'
                if ($validatedData['status'] === 'active') {
                    ScholarshipAdmissionSetting::where('status', 'active')
                        ->update(['status' => 'inactive']);
                }

                // 🔹 Create the main scholarship setting
                $scholarshipSetting = ScholarshipAdmissionSetting::create([
                    'name' => $validatedData['year'],
                    'status' => $validatedData['status'],
                ]);

                // 🔹 Create categories and related levels
                $categoryLinks = [];
                foreach ($validatedData['categories'] as $categoryData) {
                    $category = Category::create([
                        'name' => $categoryData['name'],
                        'amount' => $categoryData['amount'],
                        'status' => $categoryData['status'],
                    ]);

                    $categoryId = $category->id;

                    // Class levels
                    $classLevelsData = [];
                    foreach ($categoryData['levels'] as $level) {
                        $classLevelsData[] = [
                            'category_id' => $categoryId,
                            'class_name' => $level,
                            'status' => $categoryData['status'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    if (!empty($classLevelsData)) {
                        ClassLevel::insert($classLevelsData);
                    }

                    $categoryLinks[] = [
                        'scholarship_admission_setting_id' => $scholarshipSetting->id,
                        'category_id' => $categoryId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if (!empty($categoryLinks)) {
                    DB::table('scholarship_admission_setting_categories')->insert($categoryLinks);
                }

                // 🔹 Attach Award Types
                $awardTypeLinks = [];
                foreach ($validatedData['awardTypeIds'] as $awardTypeId) {
                    $awardTypeLinks[] = [
                        'scholarship_admission_setting_id' => $scholarshipSetting->id,
                        'award_type_id' => $awardTypeId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if (!empty($awardTypeLinks)) {
                    ScholarshipAdmissionSettingAwardType::insert($awardTypeLinks);
                }

                return response()->json([
                    'message' => 'Scholarship setup created successfully',
                    'data' => [
                        'id' => $scholarshipSetting->id,
                        'year' => $scholarshipSetting->name,
                        'status' => $scholarshipSetting->status,
                    ]
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create scholarship setup',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function getScholarSettingSetupList(Request $request)
    {
        try {
            // Get pagination parameters with defaults
            $perPage = $request->get('per_page', 5);
            $page = $request->get('page', 1);

            // Use paginate instead of get for pagination support
            $scholarshipSettings = ScholarshipAdmissionSetting::with([
                'categories.classLevels',
                'awardTypes'
            ])->orderBy('created_at', 'desc')->paginate($perPage, ['*'], 'page', $page);

            $result = $scholarshipSettings->map(function ($setting) {
                $categories = $setting->categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'amount' => $category->amount,
                        'status' => $category->status,
                        'levels' => $category->classLevels->pluck('class_name')->toArray()
                    ];
                })->toArray();

                $awardTypes = $setting->awardTypes->map(function ($awardType) {
                    return [
                        'id' => $awardType->id,
                        'award_name' => $awardType->award_name
                    ];
                })->toArray();

                return [
                    'id' => $setting->id,
                    'year' => $setting->name,
                    'status' => $setting->status,
                    'categories' => $categories,
                    'award_types' => $awardTypes
                ];
            });

            return response()->json([
                'message' => 'Scholarship settings retrieved successfully',
                'data' => $result,
                'pagination' => [
                    'current_page' => $scholarshipSettings->currentPage(),
                    'last_page' => $scholarshipSettings->lastPage(),
                    'per_page' => $scholarshipSettings->perPage(),
                    'total' => $scholarshipSettings->total(),
                    'from' => $scholarshipSettings->firstItem(),
                    'to' => $scholarshipSettings->lastItem(),
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve scholarship settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getAwardTypes(Request $request)
    {
        try {
            $awardTypes = DB::table('award_types')->select('id', 'award_name')->get();

            return response()->json([
                'message' => 'Award types retrieved successfully',
                'data' => $awardTypes
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve award types',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateScholarshipSetting(Request $request, $id)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'year' => 'required|string',
            'categories' => 'required|array',
            'categories.*.id' => 'sometimes|integer|exists:categories,id',
            'categories.*.name' => 'required|string',
            'categories.*.amount' => 'required|string',
            'categories.*.status' => 'required|string|in:active,inactive',
            'categories.*.levels' => 'required|array',
            'categories.*.levels.*' => 'required|string',
            'awardTypeIds' => 'required|array',
            'awardTypeIds.*' => 'required|integer|exists:award_types,id',
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            // Find the scholarship setting
            $scholarshipSetting = ScholarshipAdmissionSetting::findOrFail($id);

            // Wrap everything in a database transaction
            return DB::transaction(function () use ($validatedData, $scholarshipSetting) {
                // Update the scholarship admission setting
                $scholarshipSetting->update([
                    'name' => $validatedData['year'],
                    'status' => $validatedData['status'],
                ]);

                // Detach existing category and award type relationships
                DB::table('scholarship_admission_setting_categories')
                    ->where('scholarship_admission_setting_id', $scholarshipSetting->id)
                    ->delete();

                ScholarshipAdmissionSettingAwardType::where('scholarship_admission_setting_id', $scholarshipSetting->id)
                    ->delete();

                // Handle categories - always create new categories to preserve historical amounts
                $categoryLinks = [];
                foreach ($validatedData['categories'] as $categoryData) {
                    // Always create a new category to preserve historical amounts
                    $category = Category::create([
                        'name' => $categoryData['name'],
                        'amount' => $categoryData['amount'],
                        'status' => $categoryData['status'],
                    ]);

                    $categoryId = $category->id;

                    // Create class levels for this new category
                    $classLevelsData = [];
                    foreach ($categoryData['levels'] as $level) {
                        $classLevelsData[] = [
                            'category_id' => $categoryId,
                            'class_name' => $level,
                            'status' => $categoryData['status'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    if (!empty($classLevelsData)) {
                        ClassLevel::insert($classLevelsData);
                    }

                    // Add to category links for this scholarship setting
                    $categoryLinks[] = [
                        'scholarship_admission_setting_id' => $scholarshipSetting->id,
                        'category_id' => $categoryId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                // Insert category links using DB facade
                if (!empty($categoryLinks)) {
                    DB::table('scholarship_admission_setting_categories')->insert($categoryLinks);
                }

                // Link award types to the scholarship setting
                $awardTypeLinks = [];
                foreach ($validatedData['awardTypeIds'] as $awardTypeId) {
                    $awardTypeLinks[] = [
                        'scholarship_admission_setting_id' => $scholarshipSetting->id,
                        'award_type_id' => $awardTypeId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if (!empty($awardTypeLinks)) {
                    ScholarshipAdmissionSettingAwardType::insert($awardTypeLinks);
                }

                // Return success response
                return response()->json([
                    'message' => 'Scholarship setting updated successfully',
                    'data' => [
                        'id' => $scholarshipSetting->id,
                        'year' => $scholarshipSetting->name,
                        'status' => $scholarshipSetting->status,
                    ]
                ], 200);
            });
        } catch (\Exception $e) {
            // Return error response
            return response()->json([
                'message' => 'Failed to update scholarship setting',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteScholarshipSetting($id)
    {
        try {
            // Find the scholarship setting
            $scholarshipSetting = ScholarshipAdmissionSetting::findOrFail($id);

            // Wrap everything in a database transaction
            return DB::transaction(function () use ($scholarshipSetting) {
                // Detach existing category and award type relationships
                DB::table('scholarship_admission_setting_categories')
                    ->where('scholarship_admission_setting_id', $scholarshipSetting->id)
                    ->delete();

                ScholarshipAdmissionSettingAwardType::where('scholarship_admission_setting_id', $scholarshipSetting->id)
                    ->delete();

                // Delete the scholarship setting
                $scholarshipSetting->delete();

                // Return success response
                return response()->json([
                    'message' => 'Scholarship setting deleted successfully'
                ], 200);
            });
        } catch (\Exception $e) {
            // Return error response
            return response()->json([
                'message' => 'Failed to delete scholarship setting',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getActiveCategories(Request $request)
    {
        try {
            $categories = Category::where('status', 'active')->get();

            return response()->json([
                'message' => 'Active categories retrieved successfully',
                'data' => $categories
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve active categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getScholarshipAnalytics(Request $request)
    {
        try {
            // Raw SQL queries for analytics
            $totalSettings = DB::select("
                SELECT COUNT(*) as total 
                FROM scholarship_admission_settings
            ")[0]->total;

            $activeSettings = DB::select("
                SELECT COUNT(*) as active 
                FROM scholarship_admission_settings 
                WHERE status = 'active'
            ")[0]->active;

            $inactiveSettings = DB::select("
                SELECT COUNT(*) as inactive 
                FROM scholarship_admission_settings 
                WHERE status = 'inactive'
            ")[0]->inactive;

            return response()->json([
                'message' => 'Scholarship analytics retrieved successfully',
                'data' => [
                    'total_settings' => $totalSettings,
                    'active_settings' => $activeSettings,
                    'inactive_settings' => $inactiveSettings
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve scholarship analytics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
