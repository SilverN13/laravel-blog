<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Symfony\Component\VarDumper\Caster\RedisCaster;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{

    protected $user;
    public function __construct(User $user)
    {
        $this->user = $user;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.users.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.users.add');
    }

    public function getUserDatatable()
    {
        if (auth()->user()->can('viewAny', $this->user)) {
            $data = User::select('*');
        } else {
            $data = User::where('id', auth()->user()->id);
        }
        return   Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '';
                if (auth()->user()->can('update', $row)) {
                    $btn .= '<a href="' . Route('dashboard.users.edit', $row->id) . '"  class="edit btn btn-success btn-sm" ><i class="fa fa-edit"></i></a>';
                }
                if (auth()->user()->can('delete', $row)) {
                    $btn .= '

                        <a id="deleteBtn" data-id="' . $row->id . '" class="edit btn btn-danger btn-sm"  data-toggle="modal" data-target="#deletemodal"><i class="fa fa-trash"></i></a>';
                }
                return $btn;
            })
            ->addColumn('status', function ($row) {
                return $row->status == null ? __('word.not activated') : __('word.' . $row->status);
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $r)
    {
        $this->authorize('update', $this->user);
        $data = [

            'name' => 'required | string',
            'email' => 'required | email| unique:users',
            'status' => 'nullable|in:null,admin,writer',
            'password' => 'required | min:8',
        ];
        $valData = $r->validate($data);
        User::create([
            'name' => $r->name,
            'status' => $r->status,
            'email' => $r->email,
            'password' => bcrypt($r->password),
        ]);
        // dd($r->all());
        return redirect()->route('dashboard.users.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);
        return view('dashboard.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $r, User $user)
    {
        $this->authorize('update', $user);
        $user->update($r->all());
        return redirect()->route('dashboard.users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $r)
    {
        $this->authorize('delete', $this->user);
        if (is_numeric($r->id)) {
            User::where('id', $r->id)->delete();
        }

        return redirect()->route('dashboard.users.index');
    }
}
