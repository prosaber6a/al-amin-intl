<?php

namespace App\Http\Controllers;

use App\Http\Requests\PilgrimRequest;
use App\Models\Agent;
use App\Models\Group;
use App\Models\Package;
use App\Models\Pilgrim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class PilgrimController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $date = Pilgrim::select(['id', 'given_name', 'sure_name', 'passport_no', 'agent_id', 'type', 'created_at', 'updated_at'])->orderBy('created_at', 'desc')->get();
            return DataTables::of($date)
                ->addColumn('agent', function ($_data) {
                    return $_data->agent ? $_data->agent->name : 'N/A';
                })
                ->editColumn('created_at', function ($_data) {
                    return $_data->created_at->format('j M Y, g:i a');
                })
                ->editColumn('updated_at', function ($_data) {
                    return $_data->created_at->format('j M Y, g:i a');
                })
                ->removeColumn('agent_id')
                ->addIndexColumn()
                ->toJson();
        }
        return view('pilgrim.index');
    }

    /**
     * Return agent, group and package list
     */
    public function agentGroupPackageList()
    {
        try {
            $agents = Agent::select(['id', 'name'])->orderBy('name', 'asc')->get();
            $groups = Group::select(['id', 'name'])->orderBy('name', 'asc')->get();
            $packages = Package::select(['id', 'name'])->orderBy('name', 'asc')->get();

            return response()->json([
                'status' => 'success',
                'agents' => $agents,
                'groups' => $groups,
                'packages' => $packages,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error fetching agent, group, and package list for pilgirm create: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch data. Please try again later.',
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PilgrimRequest $request)
    {
        // Validation
        $validated = $request->validated();
        // get id
        $id = intval($validated['id']);
        //init image name
        $image_name = '';
        // set update or insert
        if ($validated['action'] === 'update' && $id > 0) {
            $pilgrim = Pilgrim::find($id);
            // set old image name
            // $image_name = $agent->photo;

            /*if ($request->hasFile('photo')) {
                // delete old image
                if (Storage::exists('uploads/agents/' . $image_name)) {
                    try {
                        Storage::delete('uploads/users/' . $image_name);
                    } catch (\Exception $exception) {
                        // Log file delete error
                        Log::error('Agent image delete error: ' . $exception->getMessage());
                        return response()->json(['error' => 'An unexpected error occured while deleteing old image'], 500);
                    }
                }


                // store new image
                $store = $this::store_image($request->file('photo'));
                if (!$store['status']) {
                    return response()->json(['error' => 'An unexpected error occured while uploading new image'], 500);
                }

                //set image name
                $image_name = $store['name'];
            }*/
        } else {
            $pilgrim = new Pilgrim();
            /*if ($request->hasFile('photo')) {
                $store = $this::store_image($request->file('photo'));
                if (!$store['status']) {
                    return response()->json(['error' => 'An unexpected error occured while uploading new image'], 400);
                }

                //set image name
                $image_name = $store['name'];
            }*/
        }


        // set value
        if (!empty($validated['agent_id'])) {
            $pilgrim->agent_id = $validated['agent_id'];
        }

        if (!empty($validated['group_id'])) {
            $pilgrim->group_id = $validated['group_id'];
        }

        if (!empty($validated['package_id'])) {
            $pilgrim->package_id = $validated['package_id'];
        }


        $pilgrim->type = $validated['type'];
        $pilgrim->given_name = $validated['given_name'];
        $pilgrim->sure_name = $validated['sure_name'];
        $pilgrim->dob = date('Y-m-d', strtotime($validated['dob']));
        $pilgrim->sex = $validated['sex'];
        if (!empty($validated['place_of_birth'])) {
            $pilgrim->place_of_birth = $validated['place_of_birth'];
        }
        $pilgrim->passport_no = $validated['passport_no'];
        $pilgrim->p_issue_date = date('Y-m-d', strtotime($validated['p_issue_date']));
        $pilgrim->p_expiry_date = date('Y-m-d', strtotime($validated['p_expiry_date']));
        $pilgrim->mobile = $validated['mobile'];
        if (!empty($validated['email'])) {
            $pilgrim->email = $validated['email'];
        }
        if (!empty($validated['address'])) {
            $pilgrim->address = $validated['address'];
        }
        // $pilgrim->files = $validated[''];
        if ($validated['type'] === 'Hajj') {
            if (!empty($validated['pre_registration_no'])) {
                $pilgrim->pre_registration_no = $validated['pre_registration_no'];
            }
            if (!empty($validated['mofa_no'])) {
                $pilgrim->mofa_no = $validated['mofa_no'];
            }
            if (!empty($validated['registration_status'])) {
                $pilgrim->registration_status = $validated['registration_status'];
            }
            if (!empty($validated['registration_date'])) {
                $pilgrim->registration_date = date('Y-m-d', strtotime($validated['registration_date']));
            }
            if (!empty($validated['mahrem_name'])) {
                $pilgrim->mahrem_name = $validated['mahrem_name'];
            }
            if (!empty($validated['mahrem_relation'])) {
                $pilgrim->mahrem_relation = $validated['mahrem_relation'];
            }
            $pilgrim->is_first_time = $validated['is_first_time'] ?? true;
            if (!empty($validated['medical_certificate_no'])) {
                $pilgrim->medical_certificate_no = $validated['medical_certificate_no'];
            }
        }
        $pilgrim->remarks = $validated['remarks'];


        try {
            $pilgrim->save();
        } catch (\Exception $exception) {
            // log file save error
            Log::error('Pilgrim save error: ' . $exception->getMessage());
            // return response
            return response()->json(['error' => 'An unexpected error occured while inserting data'], 500);
        }

        return response()->json(['success' => 'success'], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pilgrim $pilgrim)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pilgrim $pilgrim)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pilgrim $pilgrim)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pilgrim $pilgrim)
    {
        //
    }
}
