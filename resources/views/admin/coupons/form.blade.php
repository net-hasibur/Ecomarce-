@extends('layouts.store') @section('content')
    <section class="mx-auto max-w-2xl px-5 py-14">
        <h1 class="text-3xl font-black">{{ $coupon->exists ? 'Edit coupon' : 'Create coupon' }}</h1>
        <form class="mt-7 rounded-2xl bg-white p-7 shadow-sm" method="POST"
            action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}">@csrf
            @if ($coupon->exists)
                @method('PUT')
            @endif
            <div class="grid gap-4 sm:grid-cols-2"><label>Code<input class="mt-1 w-full rounded border p-3" name="code"
                        value="{{ old('code', $coupon->code) }}" required></label><label>Type<select
                        class="mt-1 w-full rounded border p-3" name="type">
                        <option value="percentage" @selected($coupon->type === 'percentage')>Percentage</option>
                        <option value="flat" @selected($coupon->type === 'flat')>Flat amount</option>
                    </select></label><label>Value<input class="mt-1 w-full rounded border p-3" type="number" step=".01"
                        name="value" value="{{ old('value', $coupon->value) }}" required></label><label>Minimum
                    order<input class="mt-1 w-full rounded border p-3" type="number" step=".01" name="minimum_order"
                        value="{{ old('minimum_order', $coupon->minimum_order) }}"></label><label>Usage limit<input
                        class="mt-1 w-full rounded border p-3" type="number" name="usage_limit"
                        value="{{ old('usage_limit', $coupon->usage_limit) }}"></label><label>Expiry<input
                        class="mt-1 w-full rounded border p-3" type="date" name="expires_at"
                        value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}"></label></div><label
                class="mt-5 block"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->exists ? $coupon->is_active : true))>
                Active and usable</label><button class="mt-6 rounded-xl bg-orange-500 px-5 py-3 font-bold">Save
                coupon</button>
        </form>
    </section>
@endsection
