<div class=" border rounded shadow-sm bg-light">

    <h1>&#x1F4A1 {{ $brightness }}%</h1>
    <div class="p-3">
    <div class="progress"  style="height: 30px;" role="progressbar" aria-label="Warning striped example" aria-valuenow="{{ $brightness }}%" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar progress-bar-striped bg-warning" style="width: {{ $brightness }}%"></div>

    </div>
    <div class="mt-3 d-flex flex-wrap gap-2">
    <button class="btn btn-outline-danger px-4" wire:click="Off">🔴 Off</button>
    <button class="btn btn-outline-dark px-4" wire:click="decrement" @if ($brightness < 10) disabled @endif>-</button>
    <button class="btn btn-outline-dark px-4" wire:click="increment" @if ($brightness > 90) disabled @endif>+</button>
    <button class="btn btn-outline-success px-4" wire:click="ON">🟢 ON</button>
</div>


</div>
</div>
</div>
