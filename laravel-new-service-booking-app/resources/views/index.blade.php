<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services</title>
</head>
<body>
    <h1>Services</h1>
    
    <a href="{{ route('service.create') }}">Create New Service</a>
    
    <div>
        @foreach($services as $service)
            <div style="border: 1px solid #ccc; padding: 10px; margin: 10px;">
                <h3>{{ $service->title }}</h3>
                <p>{{ $service->description }}</p>
                <p>Duration: {{$service->duration}}minutes</p>
                <p>Price: ${{ $service->price }}</p>
                
                @if($service->image)
                    <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->name }}" style="max-width: 200px;">
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>