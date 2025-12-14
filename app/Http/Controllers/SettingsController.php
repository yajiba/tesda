<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppSettings;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    /**
     * Display the settings page
     */
    public function index()
    {
        $settings = AppSettings::all();
        return view('admin.settings', [
            'page_title' => 'App Settings',
            'settings' => $settings
        ]);
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        try {
            DB::beginTransaction();

            // Validate the request
            $validatedData = $request->validate([
                'settings' => 'required|array',
                'settings.app_name' => 'nullable|string|max:255',
                'settings.app_email' => 'nullable|email|max:255',
                'settings.app_phone' => 'nullable|string|max:50',
                'settings.app_address' => 'nullable|string|max:500',
                'settings.app_logo' => 'nullable|string|max:2000000' // Allow up to ~1.5MB base64
            ]);

            $updatedCount = 0;
            foreach ($request->settings as $key => $value) {
                // Only update if value is not null or empty
                if ($value !== null) {
                    AppSettings::set($key, $value);
                    $updatedCount++;
                }
            }

            DB::commit();

            // Clear cache so new settings take effect immediately
            \Cache::forget('app_settings');

            return response()->json([
                'status' => 'success',
                'message' => "Settings updated successfully! ($updatedCount settings changed)"
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollback();
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a specific setting
     */
    public function getSetting($key)
    {
        $setting = AppSettings::where('key', $key)->first();

        if (!$setting) {
            return response()->json([
                'status' => 'error',
                'message' => 'Setting not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $setting
        ]);
    }

    /**
     * Get all settings
     */
    public function getAllSettings()
    {
        $settings = AppSettings::getAllSettings();

        return response()->json([
            'status' => 'success',
            'data' => $settings
        ]);
    }
}
