<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Location;

class LocationController extends Controller
{
    /**
     * User registration
     */
    public function register(Request $request){
        $user = new User;
        $user->username = $request->username;
        $user->password = bcrypt($request->password);
        $user->fullname = $request->fullname;
        $user->token = '';
        $user->save();

        return response()->json([
            'msg' => 'User successfully registered.'
        ], 200);
    }

    /**
     * User login
     */
    public function login(Request $request){
        $username = $request->username;
        $password = $request->password;

        $user = User::where('username', $username)->first();

        if($user && Hash::check($password, $user->password)){
            $token = bin2hex(random_bytes(8));
            $user->token = $token;
            $user->save();

            return response()->json([
                'token' => $token
            ], 200);
        }

        return response()->json([
            'msg' => 'Access Denied.'
        ], 400);
    }

    /**
     * User logout
     */
    public function logout(Request $request){
        $token = $request->bearerToken();

        if(!$token){
            return response()->json(['msg' => 'No Token Provided.'], 400);
        }

        $user = User::where('token', $token)->first();

        if(!$user){
            return response()->json(['msg' => 'Invalid Token.'], 400);
        }

        $user->token = '';
        $user->save();

        return response()->json(['msg' => 'Logged out.'], 200);
    }

    /**
     * CREATE LOCATION
     */
    public function create(Request $request){
        $token = $request->bearerToken();

        if(!$token){
            return response()->json(['msg' => 'No Token Provided.'], 400);
        }

        $user = User::where('token', $token)->first();

        if(!$user){
            return response()->json(['msg' => 'Invalid Token.'], 400);
        }

        $location = new Location;
        $location->user_id = $user->user_id;
        $location->location = $request->location;
        $location->latitude = $request->latitude;
        $location->longitude = $request->longitude;
        $location->save();

        return response()->json([
            'msg' => 'Location saved successfully.'
        ], 201);
    }

    /**
     * READ ALL LOCATIONS
     */
    public function read(Request $request){
        $token = $request->bearerToken();

        if(!$token){
            return response()->json(['msg' => 'No Token Provided.'], 400);
        }

        $user = User::where('token', $token)->first();

        if(!$user){
            return response()->json(['msg' => 'Invalid Token.'], 400);
        }

        $locations = Location::all();

        return response()->json($locations, 200);
    }

    /**
     * READ BY ID
     */
    public function read_id(Request $request, $id){
        $token = $request->bearerToken();

        if(!$token){
            return response()->json(['msg' => 'No Token Provided.'], 400);
        }

        $user = User::where('token', $token)->first();

        if(!$user){
            return response()->json(['msg' => 'Invalid Token.'], 400);
        }

        $location = Location::find($id);

        if(!$location){
            return response()->json(['msg' => 'Location not found.'], 400);
        }

        return response()->json($location, 200);
    }

    /**
     * DELETE LOCATION
     */
    public function delete(Request $request){
        $token = $request->bearerToken();

        if(!$token){
            return response()->json(['msg' => 'No Token Provided.'], 400);
        }

        $user = User::where('token', $token)->first();

        if(!$user){
            return response()->json(['msg' => 'Invalid Token.'], 400);
        }

        $location = Location::find($request->location_id);

        if(!$location){
            return response()->json(['msg' => 'Location not found.'], 400);
        }

        $location->delete();

        return response()->json([
            'msg' => 'Location deleted successfully.'
        ], 200);
    }

    /**
     * UPDATE LOCATION
     */
    public function update(Request $request){
        $token = $request->bearerToken();

        if(!$token){
            return response()->json(['msg' => 'No Token Provided.'], 400);
        }

        $user = User::where('token', $token)->first();

        if(!$user){
            return response()->json(['msg' => 'Invalid Token.'], 400);
        }

        $location = Location::find($request->location_id);

        if(!$location){
            return response()->json(['msg' => 'Location not found.'], 400);
        }

        $location->location = $request->location;
        $location->latitude = $request->latitude;
        $location->longitude = $request->longitude;
        $location->save();

        return response()->json([
            'msg' => 'Location updated successfully.'
        ], 200);
    }
}