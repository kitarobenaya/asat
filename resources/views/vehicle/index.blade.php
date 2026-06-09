@extends('be.master')
@section('menu')
    @include('be.menu')
@endsection
@section('main')
    @include('be.navbar')

    <div class="container-fluid py-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h4 class="mb-0">Vehicle Types</h4>
          <p class="text-muted text-sm">Manage your vehicle types</p>
        </div>
      </div>
      @include('vehicle.tabel', ['vehicles' => $vehicles])
      <form action="" method="POST" id="deleteVehicle"> 
        @csrf 
        @method('DELETE') 
      </form>
    </div>

    <script>
      const delButton = document.querySelectorAll('button#deleteButton');
      const form = document.querySelector('form#deleteVehicle');

      delButton.forEach((button) => {
        button.addEventListener('click', function(e) {
          var url = this.getAttribute('data-action');
          swal({
            title: "Are Your Sure?",
            text: "vehicle type can't be recycle!",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes",
            cancelButtonText: "Cancel",
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6"
          }, function(isConfirm) {
            if (isConfirm) {
              form.setAttribute('action', url);
              form.submit();
            }
          });
        });
      });

      @if(session('success'))
        swal("Success!", "{{ session('success') }}", "success");
      @endif

      @if(session('error'))
        swal("Error!", "{{ session('error') }}", "error");
      @endif
    </script>

      @endsection
