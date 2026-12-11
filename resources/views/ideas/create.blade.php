<x-layout>

    <form action="/ideas" method="POST">
        @csrf
        <div class="col-span-full">
            <label for="descriptions" class="block text-sm/6 font-medium text-white">Create New Idea</label>
            <div class="mt-2">
                <textarea name="descriptions" id="descriptions" rows="3"
                    class="textarea w-full @error('descriptions') textarea-error @enderror"></textarea>

                <x-forms.error name='descriptions'></x-forms.error>

            </div>
            <p class="mt-3 text-sm/6 text-gray-400">Have an idea you want to save later?</p>
        </div>
        <div class="mt-6 flex items-center gap-x-6">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>

</x-layout>
