@extends('be.master')
@section('menu')
    @include('be.menu')
@endsection
@section('main')
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
        <div class="container-fluid py-1 px-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
                    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">{{ $title }}</li>
                </ol>
                <h6 class="font-weight-bolder mb-0">{{ $title }}</h6>
            </nav>
            <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                <div class="ms-md-auto pe-md-3 d-flex align-items-center gap-2 flex-wrap">
                    @foreach(['motorcycle' => 'MOTORCYCLE', 'car' => 'CAR', 'other' => 'OTHER'] as $type => $label)
                        <button type="button"
                            class="btn btn-sm vehicle-type-btn mb-0 {{ $loop->first ? 'bg-gradient-dark text-white' : 'btn-outline-dark' }}"
                            data-type="{{ $type }}">
                            {{ $label }}
                        </button>
                    @endforeach
                    <form action="{{ route('transactions.enter') }}" method="POST" id="enterForm" class="d-inline">
                        @csrf
                        <input type="hidden" name="location_id" id="enterLocationId" value="{{ $locationStats->first()['location']->id ?? '' }}">
                        <input type="hidden" name="vehicle_type" id="enterVehicleType" value="motorcycle">
                        <button type="submit" class="btn bg-gradient-primary btn-sm mb-0">
                            <i class="fas fa-plus me-1"></i> ENTER VEHICLE
                        </button>
                    </form>
                </div>
                <ul class="navbar-nav justify-content-end">
                    <li class="nav-item d-flex align-items-center">
                        <a href="javascript:;" class="nav-link text-body font-weight-bold px-0">
                            <i class="fa fa-user me-sm-1"></i>
                            <span class="d-sm-inline d-none">Sign Out</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-9">
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card overflow-hidden" style="background: linear-gradient(135deg, #1a1f3c 0%, #2d3561 100%); min-height: 160px;">
                            <div class="card-body d-flex flex-column justify-content-center text-white p-4">
                                <img src="{{ asset('be/assets/img/parkir.png') }}" class="navbar-brand-img h-100" alt="image">
                                <p class="text-xs mb-1 opacity-8 text-center font-weight-bolder" id="currentDay">-</p>
                                <p class="text-xs mb-1 opacity-8 text-center" id="currentDate">-</p>
                                <h3 class="font-weight-bolder mb-0 text-md text-center text-white text-sm" id="currentTime">00 : 00 : 00</h3>
                            </div>
                        </div>
                    </div>

                    @foreach($locationStats as $stat)
                        <div class="col-md-3 mb-3">
                            <div class="card location-card h-100 cursor-pointer border {{ $loop->first ? 'border-primary border-2' : '' }}"
                                data-location-id="{{ $stat['location']->id }}"
                                style="cursor: pointer;">
                                <div class="card-body p-3">
                                    <h6 class="font-weight-bolder text-xs text-center mb-3">{{ $stat['location']->location_name }}</h6>
                                    <div class="d-flex justify-content-between mb-3">
                                        <div class="text-center">
                                            <i class="fas fa-motorcycle text-secondary mb-1 d-block"></i>
                                            <span class="text-xs font-weight-bold">{{ $stat['location']->max_motorcycles }}</span>
                                        </div>
                                        <div class="text-center">
                                            <i class="fas fa-car text-secondary mb-1 d-block"></i>
                                            <span class="text-xs font-weight-bold">{{ $stat['location']->max_cars }}</span>
                                        </div>
                                        <div class="text-center">
                                            <i class="fas fa-truck text-secondary mb-1 d-block"></i>
                                            <span class="text-xs font-weight-bold">{{ $stat['location']->max_others }}</span>
                                        </div>
                                    </div>
                                    <hr class="horizontal dark my-2">
                                    <div class="d-flex justify-content-around availability-row"
                                        data-motorcycle="{{ $stat['available']['motorcycle'] }}"
                                        data-car="{{ $stat['available']['car'] }}"
                                        data-other="{{ $stat['available']['other'] }}">
                                        <div class="text-center avail-motorcycle">
                                            <i class="fas fa-motorcycle mb-1 d-block avail-icon"></i>
                                            <span class="text-xs font-weight-bold avail-count">{{ $stat['available']['motorcycle'] }}</span>
                                        </div>
                                        <div class="text-center avail-car">
                                            <i class="fas fa-car mb-1 d-block avail-icon"></i>
                                            <span class="text-xs font-weight-bold avail-count">{{ $stat['available']['car'] }}</span>
                                        </div>
                                        <div class="text-center avail-other">
                                            <i class="fas fa-truck mb-1 d-block avail-icon"></i>
                                            <span class="text-xs font-weight-bold avail-count">{{ $stat['available']['other'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card">
                    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Transaction Input Form</h6>
                        <button type="submit" form="exitForm" class="btn bg-gradient-dark btn-sm mb-0">
                            <i class="fas fa-plus me-1"></i> EXIT VEHICLE
                        </button>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('transactions.exit') }}" method="POST" id="exitForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ticket Number</label>
                                    <textarea name="ticket_number" id="ticket_number_input" class="form-control @error('ticket_number') is-invalid @enderror" rows="4" placeholder="Klik tiket di panel kanan atau masukkan nomor tiket" required>{{ old('ticket_number') }}</textarea>
                                    @error('ticket_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Police Number</label>
                                    <textarea name="police_number" id="police_number_input" class="form-control @error('police_number') is-invalid @enderror" rows="4" placeholder="Masukkan nomor polisi" required>{{ old('police_number') }}</textarea>
                                    @error('police_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card h-100">
                    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0" id="tickets_panel_title">Active Tickets</h6>
                        <span class="badge bg-gradient-primary" role="button" id="view_all_button" style="cursor: pointer;">View All</span>
                    </div>
                    <div class="card-body pt-2">
                        <div id="active_tickets_list">
                            @forelse($recentTickets as $ticket)
                                @include('transactions._ticket-item', ['ticket' => $ticket, 'clickable' => true])
                            @empty
                                <p class="text-sm text-muted text-center py-4 tickets-empty-msg">There's no active ticket</p>
                            @endforelse
                        </div>
                        <div id="completed_tickets_list" class="d-none">
                            @forelse($completedTickets as $ticket)
                                @include('transactions._ticket-item', ['ticket' => $ticket, 'clickable' => false])
                            @empty
                                <p class="text-sm text-muted text-center py-4 tickets-empty-msg">There's no completed ticket</p>
                            @endforelse
                        </div>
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
      

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let selectedType = 'motorcycle';
            let selectedLocationId = document.getElementById('enterLocationId').value;

            const updateClock = () => {
                const now = new Date();
                const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

                document.getElementById('currentDay').textContent = 
                    `${days[now.getDay()]}`;

                document.getElementById('currentDate').textContent =
                    `${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;

                const pad = (n) => String(n).padStart(2, '0');
                document.getElementById('currentTime').textContent =
                    `${pad(now.getHours())} : ${pad(now.getMinutes())} : ${pad(now.getSeconds())}`;
            };

            updateClock();
            setInterval(updateClock, 1000);

            const updateAvailabilityDisplay = () => {
                document.querySelectorAll('.availability-row').forEach((row) => {
                    const available = parseInt(row.dataset[selectedType], 10);
                    const icon = row.querySelector(`.avail-${selectedType} .avail-icon`);
                    const count = row.querySelector(`.avail-${selectedType} .avail-count`);

                    row.querySelectorAll('.avail-icon').forEach((el) => {
                        el.classList.remove('text-success', 'text-danger', 'text-secondary');
                        el.classList.add('text-secondary');
                    });
                    row.querySelectorAll('.avail-count').forEach((el) => {
                        el.classList.remove('text-success', 'text-danger');
                    });

                    if (icon && count) {
                        icon.classList.remove('text-secondary');
                        icon.classList.add(available > 0 ? 'text-success' : 'text-danger');
                        count.classList.add(available > 0 ? 'text-success' : 'text-danger');
                    }
                });
            };

            document.querySelectorAll('.vehicle-type-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.vehicle-type-btn').forEach((b) => {
                        b.classList.remove('bg-gradient-dark', 'text-white');
                        b.classList.add('btn-outline-dark');
                    });
                    btn.classList.remove('btn-outline-dark');
                    btn.classList.add('bg-gradient-dark', 'text-white');
                    selectedType = btn.dataset.type;
                    document.getElementById('enterVehicleType').value = selectedType;
                    updateAvailabilityDisplay();
                });
            });

            document.querySelectorAll('.location-card').forEach((card) => {
                card.addEventListener('click', () => {
                    document.querySelectorAll('.location-card').forEach((c) => {
                        c.classList.remove('border-primary', 'border-2');
                    });
                    card.classList.add('border-primary', 'border-2');
                    selectedLocationId = card.dataset.locationId;
                    document.getElementById('enterLocationId').value = selectedLocationId;
                });
            });

            document.getElementById('enterForm').addEventListener('submit', (e) => {
                if (!selectedLocationId) {
                    e.preventDefault();
                    swal('Perhatian!', 'Pilih gedung terlebih dahulu.', 'warning');
                }
            });

            updateAvailabilityDisplay();

            const ticketInput = document.getElementById('ticket_number_input');
            const policeInput = document.getElementById('police_number_input');

            const bindParkingTicketClicks = () => {
                document.querySelectorAll('.parking_ticket').forEach((ticketEl) => {
                    ticketEl.addEventListener('click', () => {
                        document.querySelectorAll('.parking_ticket').forEach((el) => {
                            el.classList.remove('border', 'border-primary', 'border-2');
                        });
                        ticketEl.classList.add('border', 'border-primary', 'border-2');
                        ticketInput.innerHTML = ticketEl.dataset.ticketnumber;
                        policeInput.focus();
                    });
                });
            };

            bindParkingTicketClicks();

            let showingCompleted = false;
            const viewAllButton = document.getElementById('view_all_button');
            const activeTicketsList = document.getElementById('active_tickets_list');
            const completedTicketsList = document.getElementById('completed_tickets_list');
            const ticketsPanelTitle = document.getElementById('tickets_panel_title');

            viewAllButton.addEventListener('click', () => {
                showingCompleted = !showingCompleted;
                activeTicketsList.classList.toggle('d-none', showingCompleted);
                completedTicketsList.classList.toggle('d-none', !showingCompleted);
                viewAllButton.textContent = showingCompleted ? 'View Active' : 'View All';
                viewAllButton.classList.toggle('bg-gradient-dark', showingCompleted);
                viewAllButton.classList.toggle('bg-gradient-primary', !showingCompleted);
                ticketsPanelTitle.textContent = showingCompleted ? 'Completed Tickets' : 'Active Tickets';
            });

            @if(session('receipt_transaction_id'))
                swal({
                    title: 'Success!',
                    text: @json(session('success')),
                    icon: 'success',
                    buttons: {
                        cancel: 'Tutup',
                        confirm: {
                            text: 'Download PDF',
                            value: true,
                        },
                    },
                }).then((download) => {
                    if (download) {
                        window.location.href = @json(route('transactions.receipt', session('receipt_transaction_id')));
                    }
                });
            @elseif(session('success'))
                swal('Success!', @json(session('success')), 'success');
            @endif

            @if(session('error'))
                swal('Error!', @json(session('error')), 'error');
            @endif
        });
    </script>
@endsection
