<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        return response()->json([
            'success' => true,
            'data'    => $roles
        ]);
    }

    public function getAllPermissions()
    {
        $permissions = Permission::all();
        return response()->json([
            'success' => true,
            'data'    => $permissions
        ]);
    }


    public function storePermission(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name',
        ]);

        try {
            $permissionName = strtolower(str_replace(' ', '_', $request->name));

            $permission = Permission::create([
                'name'       => $permissionName,
                'guard_name' => 'web'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Permission berhasil dibuat.',
                'data'    => $permission
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat permission: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|unique:roles,name',
            'permissions'   => 'required|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {
            DB::beginTransaction();

            $role = Role::create([
                'name'       => $request->name,
                'guard_name' => 'web' // Sesuaikan guard di DB kamu
            ]);

            $role->syncPermissions($request->permissions);

            DB::commit();

            return response()->json([
                'message' => 'Role berhasil dibuat dengan permission.',
                'data'    => $role->load('permissions')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal membuat role: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'          => 'required|string|unique:roles,name,' . $id,
            'permissions'   => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {
            DB::beginTransaction();

            $role = Role::findOrFail($id);
            
            // 1. Update Nama Role
            $role->update(['name' => $request->name]);

            // 2. Sync Permissions jika ada dalam request
            if ($request->has('permissions')) {
                // Kita gunakan ID karena Spatie syncPermissions mendukung array ID
                $role->syncPermissions($request->permissions);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Role dan Permissions berhasil diperbarui.',
                'data'    => $role->load('permissions')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui role: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        if (in_array($role->name, ['superadmin', 'adopter'])) {
            return response()->json(['message' => 'Role utama tidak boleh dihapus!'], 403);
        }

        $role->delete();

        return response()->json(['message' => 'Role berhasil dihapus.']);
    }
}