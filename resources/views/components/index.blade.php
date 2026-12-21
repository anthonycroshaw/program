<!DOCTYPE html>
<x-layout>

    <div class="card card-border bg-base-100 w-96">
        <div class="card-body">
            @foreach($programs as $program)
                <li>{{ $program->title }}</li>
            @endforeach
            </div>
        </div>




</x-layout>
