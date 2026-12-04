@extends('partials.dialog')

@section('content')
    <form class="m-4" action="{{ route('dialog.confirm-dialog') }}" method="post" rel="async">
        <h2 class="text-lg font-medium text-ink">Shipping information</h2>

        <div class="mt-4 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4 pb-4 border-b border-line">
            <div>
                <label for="first-name" class="block text-sm font-medium text-ink">First name</label>
                <div class="mt-1">
                    <input type="text" id="first-name" value="Justin" name="first-name" autocomplete="given-name" class="block w-full">
                </div>
            </div>

            <div>
                <label for="last-name" class="block text-sm font-medium text-ink">Last name</label>
                <div class="mt-1">
                    <input type="text" id="last-name" value="Trudeau" name="last-name" autocomplete="family-name" class="block w-full">
                </div>
            </div>

            <div class="sm:col-span-2">
                <label for="address" class="block text-sm font-medium text-ink">Address</label>
                <div class="mt-1">
                    <input type="text" name="address" value="80 Wellington Street" id="address" autocomplete="street-address" class="block w-full">
                </div>
            </div>

            <div>
                <label for="city" class="block text-sm font-medium text-ink">City</label>
                <div class="mt-1">
                    <input type="text" name="city" value="Ottawa" id="city" class="block w-full">
                </div>
            </div>

            <div>
                <label for="country" class="block text-sm font-medium text-ink">Country</label>
                <div class="mt-1">
                    <select id="country" name="country" autocomplete="country" class="block w-full">
                        <option>Canada</option>
                        <option>Mexico</option>
                        <option>United States</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="province" class="block text-sm font-medium text-ink">Province</label>
                <div class="mt-1">
                    <input type="text" name="province" value="ON" id="province" class="block w-full">
                </div>
            </div>

            <div>
                <label for="postal-code" class="block text-sm font-medium text-ink">Postal code</label>
                <div class="mt-1">
                    <input type="text" name="postal-code" value="K1P 5K9" id="postal-code" autocomplete="postal-code" class="block w-full">
                </div>
            </div>
        </div>

        <div>
            <div class="mt-4 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                <button type="submit" class="btn w-full sm:col-start-2">
                    Confirm
                </button>
                <a type="button" href="{{ url('/tutorial/dialogs') }}" ajaxify="{{ route('dialog.delete-dialog') }}" rel="dialog" class="btn danger mt-3 w-full sm:mt-0 sm:col-start-1">
                    Delete profile
                </a>
            </div>
        </div>
    </form>
@endsection
