<form action="{{ route('locations.update', $location->id) }}" method="post" id="frm"> 
  @csrf
  @method('PUT')

  <div class="mb-3">
    <label for="location_name" class="form-label">Location Name</label>
    <div class="input-group">
      <span class="input-group-text"><i class="fas fa-book"></i></span>
      <input type="text" class="form-control" id="location_name" name="location_name" value="{{ $location->location_name }}">
    </div>
  </div>
  
  <div class="mb-3">
    <label for="max_motorcycles" class="form-label">Max Motorcycle</label>
    <div class="input-group">
      <span class="input-group-text"><i class="fas fa-tags"></i></span>
      <input type="number" class="form-control" id="max_motorcycles" name="max_motorcycles" value="{{ $location->max_motorcycles }}">
    </div>
  </div>
  
  <div class="mb-3">
    <label for="max_cars" class="form-label">Max car</label>
    <div class="input-group">
      <span class="input-group-text"><i class="fas fa-pen"></i></span>
      <input type="number" class="form-control" id="max_cars" name="max_cars" value="{{ $location->max_cars }}">
    </div>
  </div>
  
  <div class="mb-3">
    <label for="max_others" class="form-label">Max Truck/Bus/Other</label>
    <div class="input-group">
      <span class="input-group-text"><i class="fas fa-building"></i></span>
      <input type="number" class="form-control" id="max_others" name="max_others" value="{{ $location->max_others }}">
    </div>
  </div>
  
  <div class="d-flex gap-2">
    <button type="button" class="btn bg-gradient-primary" id="btnSimpan">
      <i class="fas fa-save me-1"></i> Add
    </button>
    <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary">
      <i class="fas fa-times me-1"></i> Cancel
    </a>
  </div>
</form>

<script>
  let frm = document.getElementById('frm');
  let location_name = document.getElementById('location_name');
  let max_motorcycles = document.getElementById('max_motorcycles');
  let max_cars = document.getElementById('max_cars');
  let max_others = document.getElementById('max_others');

  btnSimpan.addEventListener('click', () => {
    if(location_name.value.trim() == '') {
      location_name.focus();
      swal('Warning!', 'Location name should be filled!', 'warning');
    }
    else if(max_motorcycles.value.trim() == '') {
      max_motorcycles.focus();
      swal('Warning!', 'Max motorcycles should be filled!', 'warning');
    }
    else if(max_cars.value.trim() == '') {
      max_cars.focus();
      swal('Warning!', 'Max cars should be filled!', 'warning');
    }
    else if(max_others.value.trim() == '') {
      max_others.focus();
      swal('Warning!', 'Max other should be filled!', 'warning');
    }
    else {
      frm.submit();
    }
  })
</script>
