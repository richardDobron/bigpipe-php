@extends('partials.dialog')

@section('content')
    <div class="m-4">
        <div class="sm:flex sm:items-start">
            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full badge-danger sm:mx-0 sm:h-10 sm:w-10">
                <svg class="h-6 w-6 text-danger" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                <h3 class="text-lg leading-6 font-medium text-ink" id="modal-title">
                    Delete profile?
                </h3>
                <div class="mt-2">
                    <p class="text-sm text-muted">
                        Are you sure you want to delete your shipping profile? All of your data will be permanently removed. This action cannot be undone.
                    </p>
                </div>
            </div>
        </div>
        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
            <a href="{{ url('/tutorial/dialogs') }}" ajaxify="{{ route('dialog.close-dialogs') }}" rel="async-post" class="btn danger w-full sm:ml-3 sm:w-auto" @click="open = false">
                Delete profile
            </a>
            <button type="button" data-dismiss="modal" class="btn ghost mt-3 w-full sm:mt-0 sm:w-auto" @click="open = false">
                Cancel
            </button>
        </div>
    </div>
@endsection
