<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function createAdminPage()
    {
        return view('admin.profile.addNewAdmin');
    }

    public function createAdmin(Request $request)
    {
        $this->adminDataValidation($request);
        $data = $this->getAdminData($request);

        User::create($data);

        return back()->with('success', 'Admin Created successfully');
    }

    public function list($accountType)
    {
            $accountData = User::select(
                'id',
                'name',
                'email',
                'address',
                'created_at',
                'phone',
                'role',
                'provider'
            );


            if ($accountType == 'admin') {
                $accountData->whereIn('role', ['admin', 'superadmin']);
            } elseif ($accountType == 'user') {
                $accountData->where('role', 'user');
            }


            if (request()->filled('searchKey')) {

                $key = request('searchKey');

                $accountData->where(function ($query) use ($key) {
                    $query->whereAny(
                        ['name', 'email', 'address', 'phone'],
                        'like',
                        '%' . $key . '%'
                    );
                });
            }

            $accountData = $accountData
                ->orderBy('created_at', 'desc')
                ->paginate(5);

            return view(
                $accountType == 'admin'
                    ? 'admin.profile.adminList'
                    : 'admin.profile.userList',
                compact('accountData')
            );
    }

    public function detail($id)
    {
        $adminData = User::findOrFail($id);

        return view('admin.profile.adminDetail', compact('adminData'));
    }

    public function delete($id)
    {
        $account = User::findOrFail($id);

        if ($account->role === 'superadmin') {
            return response()->json([
                'message' => 'Superadmin account cannot be deleted.',
            ], 403);
        }

        $account->delete();

        return response()->json([
            'success' => true,
            'message' => 'Admin Deleted sucessfully',
        ]);
    }

    private function getAdminData($request)
    {
        return [
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'admin',
            'provider' => 'simple',
        ];
    }

    private function adminDataValidation($request)
    {
        $rules = [
            'name'            => 'required',
            'email'           => 'required|unique:users,email',
            'password'        => 'required|min:8',
            'confirmPassword' => 'required|same:password',

        ];

        $request->validate($rules);
    }

}
