<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use App\Http\Requests\CityRequest;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return CityResource::collection(
            City::with('province')->orderBy('code')->paginate(10)
        );
    }

    /**
     * Display cities by province.
     */
    public function byProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()
                ->with('province')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return new CityResource($city->load('province'));
    }

    /**
     * Display the specified resource.
     */
    public function show(City $city)
    {
        return new CityResource($city->load('province'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city->load('province'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
    if ($city->districts()->exists()) {
        abort(409, 'City still has districts.');
    }

    $city->delete();

    return response()->noContent();
    }
}