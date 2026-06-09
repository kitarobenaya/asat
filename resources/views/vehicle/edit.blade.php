@extends('be.master')
@section('menu')
    @include('be.menu')
@endsection
@section('main')
    @include('be.navbar')

    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-md-8 mx-auto">
          <div class="card">
            <div class="card-header pb-0">
              <div class="d-flex align-items-center">
                <h5 class="mb-0">Edit Vehicle Type</h5>
                <a href="{{ route('vehicles.index') }}" class="btn btn-link btn-sm mb-0 ms-auto">
                  <i class="fas fa-arrow-left"></i> Back
                </a>
              </div>
            </div>
            <div class="card-body">
              @include('vehicle.frmedt', ['vehicle' => $vehicle])
            </div>
          </div>
        </div>
      </div>
    </div>

      @endsection
