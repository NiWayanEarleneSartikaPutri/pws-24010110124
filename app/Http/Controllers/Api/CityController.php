<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use App\Http\Requests\CityRequest;

class CityController extends Controller
{
    public function index()
    {
        return CityResource::collection(
            City::with('province')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    public function byProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()
                ->with('province')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return new CityResource($city->load('province'));
    }

    public function show(City $city)
    {
        return new CityResource($city->load('province'));
    }

    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city->load('province'));
    }

    public function destroy(City $city)
    {
        if ($city->districts()->exists()) {
            abort(409, 'City still has districts.');
        }

        $city->delete();

        return response()->noContent();
    }

    public function restore(int $id)
    {
        $city = City::onlyTrashed()->findOrFail($id);

        $province = Province::withTrashed()
            ->find($city->province_id);

        if (!$province || $province->trashed()) {
            abort(409, 'Province is deleted.');
        }

        $city->restore();

        return new CityResource($city->load('province'));
    }
}