<x-layout>


    <form action="/ideas/{{ $idea->id }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="col-span-full">
            <label for="descriptions" class="block text-sm/6 font-medium text-white">Edit Your Idea</label>
            <div class="mt-2">
                <textarea name="descriptions" id="descriptions" rows="3" class="textarea w-full">
                        {{ $idea->descriptions }}
                    </textarea>
                <x-forms.error name='descriptions'></x-forms.error>
            </div>
            <p class="mt-3 text-sm/6 text-gray-400">Have an idea you want to save later?</p>
        </div>
        <div class="mt-6 flex items-center gap-x-6">
            <button type="submit" class="btn btn-primary">
                Update
            </button>
            <button form="delete-idea-form" type="submit" class="btn btn-error">
                Delete
            </button>
        </div>
    </form>
    <form id="delete-idea-form" action="/ideas/{{ $idea->id }}" method="POST">
        @csrf
        @method('DELETE')

    </form>




</x-layout>
