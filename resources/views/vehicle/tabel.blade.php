<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0">
        <h6>Vehicle Types List</h6>
      </div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center justify-content-center mb-0">
            <thead>
              <tr class="text-center">
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">TYPE</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">FIRST HOUR PRICE</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">ADDITIONAL HOUR PRICE</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">MAX HOUR DURATION</th>
              </tr>
            </thead>
            @if($vehicles->count() > 0) 
            @foreach ($vehicles as $vehicle)
              <tbody class="size-auto text-center">
                <tr class="hover-shadow">
                  <td>
                    <div class="d-flex px-2">
                      <div class="my-auto mx-auto">
                        <h6 class="mb-0 text-sm">{{ $loop->iteration }}</h6>
                      </div>
                    </div>
                  </td>
                  <td>
                    <p class="text-sm font-weight-bold mb-0 text-start ps-3">{{ $vehicle->type }}</p>
                  </td>
                  <td>
                    <span class="badge bg-gradient-info">{{ $vehicle->first_hour_price }}</span>
                  </td>
                  <td>
                    <span class="badge bg-gradient-info">{{ $vehicle->additional_hour_price }}</span>
                  </td>
                  <td>
                    <span class="badge bg-gradient-info">{{ $vehicle->max_day_price }}</span>
                  </td>
                  <td>
                    <div class="d-flex justify-content-center gap-2">
                      <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <button data-action="{{ route('vehicles.destroy', $vehicle->id) }}" class="btn btn-sm btn-outline-danger" id="deleteButton" type="button" data-bs-toggle="tooltip" title="Hapus">
                        <i class="fas fa-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            @endforeach
            @endif
          </table>
          @if($vehicles->count() == 0)
          <div class="d-flex justify-content-center align-items-center" style="min-height: 300px;">
            <div class="text-center">
              <div class="mb-3">
                <i class="fas fa-car-alt fa-3x text-secondary opacity-5"></i>
              </div>
              <p class="text-secondary text-lg">There's no vehicle type yet</p>
              <a href="{{ route('vehicles.create') }}" class="btn bg-gradient-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Add vehicle type
              </a>
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .hover-shadow:hover {
    background-color: #f8f9fa;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  }
  .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
  }
</style>
