<x-layout >
     
   
    <form action="/ideas" method="POST" >
         @csrf
        <div class="col-span-full">
            <label for="idea" class="block text-sm/6 font-medium text-white">New Idea</label>
                <div class="mt-2">
                    <textarea name="idea" id="idea" rows="3" class="block w-full rounded-md bg-white/5 px-3 text-white"></textarea>
                </div>
            <p class="mt-3 text-sm/6 text-gray-400">Have an idea you want to save later?</p>
        </div>
    <div class="mt-6 flex items-center justify-end gap-x-6">
        <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
    </div>
    </form>

    @if (count($ideas))
        

    <div class="mt-6 text-white">
        <h2 class="font-bold">Your Idea</h2>

        <ul class="mt-6">
            @foreach ($ideas as $idea)
                <li class="text-sm">{{$idea}}</li>
            @endforeach
        </ul>

    </div>
    @endif



    {{-- @forelse ($tasks as $task)  
        <li>{{ $task }}</li>
    @empty
         <p>There are no active tasks</p>
    @endforelse --}}


    {{-- @unless ( count($tasks))
        <p>There are no active tasks</p>
    @endunless --}}


    {{-- @if (count($tasks))
        <p>Yes We have some tasks ! How many? <?= count($tasks) ?> tasks! in fact.</p>
    @endif  --}}
    {{-- {{ $greeting }}, {{ $person }}   ! --}}
    {{-- <?php die(var_dump($tasks)) ?> --}}
    {{-- @dump($tasks) --}}
    {{-- @dd($tasks) --}}
</x-layout>


