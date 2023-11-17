<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TicketController extends Controller
{
    public function ShowTickets(Request $request){
        $basic = $request->header('Authorization');
        $split = explode(' ', $basic);
        $isAdmin = true;
        $user = $this->getPayload($split[1], $isAdmin);
        if (!$user)
            return response((array) [
                'error' => 'Unauthorized',
            ], 401);

        try {
            $input = $request->only('page', 'limit', 'search', 'filter', 'tabStatus');

            $data = Ticket::orderBy('ticket_id', 'DESC')
                    ->skip($input['page'] * $input['limit'])->take($input['limit'])
                    ->when($input['tabStatus'] !== 'all', function ($query) use ($input) {
                        if ($input['tabStatus'] === 'Pending' || $input['tabStatus'] === 'Resolved') {
                            $query->where('status', $input['tabStatus']);
                        }
                        // elseif ($input['tabStatus'] === 'In-Progress') {
                        //     $query->where('status', 'In Progress');
                        // }
                    })
                    ->when($input['tabStatus'] === 'Archived', function ($query) {
                        $query->onlyTrashed();
                    })
                    ->when(!empty($input['search']) && !empty($input['filter']), function ($query) use ($input) {
                        switch ($input['filter']) {
                            case 'searchFunction':
                                $query->where(function ($subquery) use ($input) {
                                    $subquery->where('account_number', 'LIKE', '%' . $input['search'] . '%')
                                        ->orWhere('ticket_id', 'LIKE', '%' . $input['search'] . '%');
                                });
                                break;
                            case 'account_name':
                                $query->where('account_name', 'LIKE', '%' . $input['search'] . '%');
                                break;
                            default:
                                break;
                        }
                    })
                    ->get();

            $totalData = Ticket::count();
            $totalDataWithArchived = Ticket::withTrashed()->count();
            $totalPending = Ticket::where('status', 'Pending')->count();
            $totalInProgress = Ticket::where('status', 'In Progress')->count();
            $totalResolved = Ticket::where('status', 'Resolved')->count();
            $totalArchived = Ticket::onlyTrashed()->count();

            return response((array) [
                'data' => $data,
                'totalPending' => $totalPending,
                'totalInProgress' => $totalInProgress,
                'totalResolved' => $totalResolved,
                'totalArchived' => $totalArchived,
                'totalWithArchived' => $totalDataWithArchived,
                'total' => $totalData,
                'page' => (int) $input['page'],
                'limit' => (int) $input['limit'],
            ], 200)
                ->header('Content-Type', 'application/json');
        } catch (Exception $exc) {
            return response($exc, 500);
        }
    }

    public function ViewTicket(Request $request){
        $basic = $request->header('Authorization');
        $split = explode(' ', $basic);
        $isAdmin = true;
        $user = $this->getPayload($split[1], $isAdmin);

        if (!$user)
            return response((array) [
                'error' => 'Unauthorized',
            ], 401);

        try {

            $data = Ticket::where('ticket_id', $request->route('ticket_id'))->first();

            if(!$data){
                return response((array) [
                    'message' => "No Ticket Found!",
                    'status' => 'error',
                ], 404)
                    ->header('Content-Type', 'application/json');
            }

            // Value null if path does not exist
            $data->modem_picture = isset($data->modem_picture) && $data->modem_picture === 'null'? null : env('APP_URL').$data->modem_picture;

            return response((array) [
                'data' => $data,
                'status' => 'success',
            ], 200)
                ->header('Content-Type', 'application/json');
        } catch (Exception $exc) {
            return response($exc, 500);
        }
    }

    public function AddTicket(Request $request){
        // $basic = $request->header('Authorization');
        // $split = explode(' ', $basic);
        // $isAdmin = true;
        // $user = $this->getPayload($split[1], $isAdmin);
        // if (!$user)
        //     return response((array) [
        //         'error' => 'Unauthorized',
        //     ], 401);

        try {

            $input = Validator::make($request->all(), [
                'account_number' => 'required|integer',
                'account_name' => 'required|string',
                // 'email' => 'required|string|email',
                'phone_number' => 'required|string',
                'address' => 'required|string',
                // 'title' => 'required|string',
                // 'type' => 'required|string',
                'area' => 'required|string',
                'category' => 'required|string',
                'description' => 'required|string',
                'modem_picture' => 'required',
            ]);

            if ($input->fails())
                return response([
                    'message' => $input->errors()->first(),
                    'status' => "error"
                ], 400);


            $data = $request->only(
                'account_number',
                'account_name',
                // 'email',
                'phone_number',
                'address',
                // 'title',
                // 'type',
                'area',
                'category',
                'description',
                'modem_picture',
                'status',
            );


            $recentId = Ticket::select('ticket_id')->orderBy('created_at', 'DESC')->withTrashed()->first();
            $count = $recentId ? (int) explode('.', $recentId['ticket_id'])[1] : 0;
            $data['ticket_id'] = 'TCKT.' . str_pad($count + 1, 8, '0', STR_PAD_LEFT);
            $is_ticket_exist = Ticket::where('ticket_id', $data['ticket_id'])
                ->withTrashed()
                ->first();

            $data['status'] = 'Pending';
            $data['address'] = serialize(json_decode($data['address'], true));
            $data['modem_picture'] = $this->uploadFile('/documents/tickets/images/', $data['modem_picture']);


            if ($is_ticket_exist)
                return response([
                    'message' => "Ticket already exists",
                    'status' => "error"
                ], 400);

            $ifdataIsAdded = Ticket::firstOrCreate($data);

            if(!$ifdataIsAdded){
                return response((array) [
                    'message' => 'There is an error occured while adding ticket',
                    'status' => 'failed',
                ], 400)
                    ->header('Content-Type', 'application/json');
            }

            return response((array) [
                'data' => $ifdataIsAdded,
                'status' => 'success',
                'message' => 'New Ticket (' . $ifdataIsAdded['ticket_id'] . ') Successfully Added'
            ], 201)

                ->header('Content-Type', 'application/json');
        } catch (Exception $exc) {
            return response($exc, 500);
        }
    }

    public function UpdateTicket(Request $request){
        $basic = $request->header('Authorization');
        $split = explode(' ', $basic);
        $isAdmin = true;
        $user = $this->getPayload($split[1], $isAdmin);
        if (!$user)
            return response((array) [
                'error' => 'Unauthorized',
            ], 401);

        try {

            $input = Validator::make($request->all(), [
                // 'account_number' => 'required|integer',
                // 'account_name' => 'required|string',
                // // 'email' => 'required|string',
                // 'phone_number' => 'required|string',
                // 'address' => 'required|string',
                // // 'title' => 'required|string',
                // // 'type' => 'required|string',
                // 'area' => 'required|string',
                // 'category' => 'required|string',
                // 'description' => 'required|string',
                'status' => 'required|string',
                // 'feedback' => 'required|string',
                'remarks' => 'required|string',
                'ratings' => 'required|numeric',
                'cluster' => 'required|string',
            ]);

            if ($input->fails())
                return response([
                    'message' => "Invalid Payload",
                    'status' => "error"
                ], 400);

            $data = $request->only(
                // 'account_number',
                // 'account_name',
                // // 'email',
                // 'phone_number',
                // 'address',
                // // 'title',
                // // 'type',
                // 'area',
                // 'category',
                // 'description',
                // 'modem_picture',
                'status',
                'feedback',
                'remarks',
                'ratings',
                'cluster',
            );

            $data['ticket_id'] = $request->route('ticket_id');
            $is_ticket_exist = Ticket::where('ticket_id', $data['ticket_id'])->withTrashed()->first();
            if(!$is_ticket_exist)
                return response([
                    'message' => "Ticket does not exist",
                    'status' => "error"
                ], 400);

            // $is_title_exist = Ticket::where('ticket_id', '!=', $data['ticket_id'])->where('title', $data['title'])->withTrashed()->first();

            // if ($is_title_exist)
            //     return response([
            //         'message' => "Title is already used",
            //         'status' => "error"
            //     ], 400);

            // For getting the resolved date
            $dateNow = Carbon::now();
            $resolvedDate = $dateNow->diffForHumans($is_ticket_exist['created_at']);

            $data['timing'] = $resolvedDate;
            $data['updated_by'] = $user['id'];

            $ifDataEdited = Ticket::where('ticket_id', $request->route('ticket_id'))
                            ->update($data);

            // $temp = Ticket::select('timing')->where('ticket_id', $request->route('ticket_id'))->get()->first();
            // dd($temp);

            if(!$ifDataEdited){
                return response((array) [
                    'message' => 'There is an error occurred while updating',
                    'status' => 'error',
                ], 400)
                    ->header('Content-Type', 'application/json');
            }

            return response((array) [
                'data' => $ifDataEdited,
                'message' => $request->route('ticket_id') . ' Update Successfully',
                'status' => 'success',
            ], 201)
                ->header('Content-Type', 'application/json');
        } catch (Exception $exc) {
            return response($exc, 500);
        }
    }

    public function ArchiveTicket(Request $request)
    {
        $basic = $request->header('Authorization');
        $split = explode(' ', $basic);
        $isAdmin = true;
        $user = $this->getPayload($split[1], $isAdmin);
        if (!$user)
            return response((array) [
                'error' => 'Unauthorized',
            ], 401);

        try {

            $is_exist = Ticket::where('ticket_id', $request->route('ticket_id'))->first();

            if (!$is_exist)
                return response([
                    'message' => "Cannot find ticket",
                    'status' => "error"
                ], 400);


            Ticket::where('ticket_id', $request->route('ticket_id'))
                ->update([
                    'status' => 'Archived',
                    'deleted_at' => now(),
                    'deleted_by' => $user['id']
                ]);

            return response((array) [
                'status' => 'success',
                'message' => $is_exist['ticket_id'] . ' Successfully Archived'
            ], 201)

                ->header('Content-Type', 'application/json');
        } catch (Exception $exc) {
            return response((array)
            [
                'message' => $exc,
                'status' => "error"
            ], 500);
        }
    }



}
