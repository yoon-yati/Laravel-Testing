<x-layout>

    <div class="card bg-neutral mt-6 text-white p-6">

        <div>
            {{ $idea->descriptions }}

        </div>

        <div class="mt-6">
            <a href="/ideas/{{ $idea->id }}/edit" class="btn btn-accent">
                Edit
            </a>
        </div>


    </div>
</x-layout>
