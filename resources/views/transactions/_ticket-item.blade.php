<div class="d-flex mb-3 p-2 border-radius-lg" style="background: #f8f9fa;">
    <div class="d-flex flex-column justify-content-center flex-grow-1 {{ $clickable ? 'cursor-pointer parking_ticket' : '' }}"
        @if($clickable) data-ticketnumber="{{ $ticket->ticket_number }}" @endif>
        <h6 class="text-xs mb-0 font-weight-bold">{{ $ticket->ticket_number }}</h6>
        <p class="text-xs text-secondary mb-0">
            {{ $ticket->location->location_name }} &middot;
            {{ strtoupper($ticket->vehicleType->type) }}
        </p>
        <p class="text-xs text-muted mb-0">
            IN: {{ $ticket->entry_time->format('d M Y H:i') }}
            @if($ticket->exit_time)
                <br>OUT: {{ $ticket->exit_time->format('d M Y H:i') }}
            @endif
        </p>
        @if($ticket->police_number)
            <p class="text-xs text-muted mb-0">{{ $ticket->police_number }}</p>
        @endif
    </div>  
    @if($ticket->exit_time)
        <a class="my-auto ms-2 cursor-pointer" href="{{ route('transactions.receipt', $ticket->id) }}" title="Download PDF">
            <i class="fas fa-file-pdf text-danger" style="font-size: 1rem"></i>
        </a>
    @endif
</div>
