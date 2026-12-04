@extends('partials.dialog')

@section('size', 'modal-sm')

@section('content')
    <div class="m-4">
        <div>
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full badge-success">
                <svg class="h-6 w-6 text-success" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div class="mt-3 text-center sm:mt-5">
                <h3 class="text-lg leading-6 font-medium text-ink" id="modal-title">
                    Payment successful
                </h3>
                <div class="mt-2">
                    <p class="text-sm text-muted">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur amet labore.
                    </p>
                </div>
            </div>
        </div>
        <div class="mt-5 sm:mt-6">
            <button data-dismiss="modal" type="button" class="btn w-full" @click="open = false">
                Cancel
            </button>
        </div>
    </div>
@endsection
