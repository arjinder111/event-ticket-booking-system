@extends('admin.layouts.app')

@section('title', 'Edit Event')

@section('content')

<div class="p-6 max-w-5xl mx-auto">

    <div class="mb-8">

        <a href="{{ route('admin.events.index') }}"
           class="text-violet-400 hover:text-violet-300">
            ← Back to Events
        </a>

        <h1 class="text-3xl font-bold text-white mt-4">
            Edit Event
        </h1>

        <p class="text-slate-400 mt-2">
            Update event information.
        </p>

    </div>

    <div class="bg-slate-900 border border-white/10 rounded-2xl p-6 md:p-8">

        <form action="{{ route('admin.events.update', $event) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.events._form')
            @include('admin.events.partials.ticket-types')

            <div class="flex gap-4 mt-8">

                <button type="submit"
                        class="bg-violet-600 hover:bg-violet-700 text-white px-8 py-3 rounded-xl font-semibold">
                    Update Event
                </button>

                <a href="{{ route('admin.events.index') }}"
                   class="bg-slate-700 hover:bg-slate-600 text-white px-8 py-3 rounded-xl">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection