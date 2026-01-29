@if($message)
    <div class="text-center py-10">
        <div class="inline-block p-8 bg-gray-100 dark:bg-gray-800 rounded-lg">
            <i class="fas fa-{{$icon}} text-5xl text-{{$color}}-500 mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-300">{{$message}}</h3>
            <p class="text-gray-600 dark:text-gray-400 mt-2">{{$description}}</p>
        </div>
    </div>
@endif