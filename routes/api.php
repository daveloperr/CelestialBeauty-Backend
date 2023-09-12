<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

# ENDPOINT FOR LOGIN USER
Route::post('account/login', 'UserController@Login')->middleware('validate-api-key')->name('loginapi');


# ENDPOINT FOR USER PROFILE
Route::get('account/profile', 'UserController@Profile')
    ->middleware(['validate-api-key', 'validate-access-token'])
    ->name('profileapi');

Route::post('account/change-password', 'UserController@ChangePassword')
    ->middleware(['validate-api-key', 'validate-access-token'])
    ->name('changepassowrdapi');


# ENDPOINT FOR TICKETS #
Route::post('ticket/list', 'TicketController@ShowTickets')
    ->middleware(['validate-api-key', 'validate-access-token'])
    ->name('ticket-list');

Route::post('ticket/add', 'TicketController@AddTicket')
    ->middleware(['validate-api-key', 'validate-access-token'])
    ->name('new-ticket');

Route::post('ticket/update/{ticket_id}', 'TicketController@UpdateTicket')
    ->middleware(['validate-api-key', 'validate-access-token'])
    ->name('new-ticket');

Route::post('ticket/archive/{ticket_id}', 'TicketController@ArchiveTicket')
    ->middleware(['validate-api-key', 'validate-access-token'])
    ->name('new-ticket');












