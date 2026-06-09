<form action="{{ route('vehicles.update', $vehicle->id) }}" method="post" id="frm"> 
  @csrf
  @method('PUT')

  <div class="mb-3">
    <label for="type" class="form-label">Vehicle Type</label>
    <div class="input-group">
      <span class="input-group-text"><i class="fas fa-car"></i></span>
      <select class="form-control" id="type" name="type">
        <option value="motorcycle" @selected($vehicle->type === 'motorcycle')>Motorcycle</option>
        <option value="car" @selected($vehicle->type === 'car')>Car</option>
        <option value="other" @selected($vehicle->type === 'other')>Truck/Bus/Other</option>
      </select>
    </div>
  </div>
  
  <div class="mb-3">
    <label for="first_hour_price" class="form-label">First Hour Price</label>
    <div class="input-group">
      <span class="input-group-text"><i class="fas fa-tags"></i></span>
      <input type="number" class="form-control" id="first_hour_price" name="first_hour_price" value="{{ $vehicle->first_hour_price }}">
    </div>
  </div>
  
  <div class="mb-3">
    <label for="additional_hour_price" class="form-label">Additional Hour Price</label>
    <div class="input-group">
      <span class="input-group-text"><i class="fas fa-pen"></i></span>
      <input type="number" class="form-control" id="additional_hour_price" name="additional_hour_price" value="{{ $vehicle->additional_hour_price }}">
    </div>
  </div>
  
  <div class="mb-3">
    <label for="max_day_price" class="form-label">Max Day Price</label>
    <div class="input-group">
      <span class="input-group-text"><i class="fas fa-clock"></i></span>
      <input type="number" class="form-control" id="max_day_price" name="max_day_price" value="{{ $vehicle->max_day_price }}">
    </div>
  </div>
  
  <div class="d-flex gap-2">
    <button type="button" class="btn bg-gradient-primary" id="btnSimpan">
      <i class="fas fa-save me-1"></i> Save
    </button>
    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
      <i class="fas fa-times me-1"></i> Cancel
    </a>
  </div>
</form>

<script>
  let frm = document.getElementById('frm');
  let type = document.getElementById('type');
  let first_hour_price = document.getElementById('first_hour_price');
  let additional_hour_price = document.getElementById('additional_hour_price');
  let max_day_price = document.getElementById('max_day_price');

  btnSimpan.addEventListener('click', () => {
    if(type.value.trim() == '') {
      type.focus();
      swal('Warning!', 'Vehicle type should be selected!', 'warning');
    }
    else if(first_hour_price.value.trim() == '') {
      first_hour_price.focus();
      swal('Warning!', 'First hour price should be filled!', 'warning');
    }
    else if(additional_hour_price.value.trim() == '') {
      additional_hour_price.focus();
      swal('Warning!', 'Additional hour price should be filled!', 'warning');
    }
    else if(max_day_price.value.trim() == '') {
      max_day_price.focus();
      swal('Warning!', 'Max hour duration should be filled!', 'warning');
    }
    else {
      frm.submit();
    }
  })
</script>
