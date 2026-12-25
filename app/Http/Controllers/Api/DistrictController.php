<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\District;
use App\Models\City;

class DistrictController extends Controller
{
    public function index()
    {
        return DistrictResource::collection(
            District::with('city')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    public function byCity(City $city)
    {
        return DistrictResource::collection(
            $city->districts()
                ->with('city')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return new DistrictResource($district->load('city'));
    }

    public function show(District $district)
    {
        return new DistrictResource($district->load('city'));
    }

    public function update(
        DistrictRequest $request,
        District $district
    ) {
        $district->update($request->validated());

        return new DistrictResource($district->load('city'));
    }

    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    public function restore(int $id)
    {
        $district = District::onlyTrashed()->findOrFail($id);

        $city = City::withTrashed()
            ->find($district->city_id);

        if (!$city || $city->trashed()) {
            abort(409, 'City is deleted.');
        }

        $district->restore();

        return new DistrictResource($district->load('city'));
    }
}