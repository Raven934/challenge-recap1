<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Service</title>
</head>
<body>
    <h1>Create New Service</h1>
    
    <form action="{{ route('service.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div>
            <label for="title">Service Title:</label>
            <input type="text" name="title" id="title" required>
        </div>
        
        <div>
            <label for="description">Description:</label>
            <textarea name="description" id="description" required></textarea>
        </div>
        
        <div>
            <label for="price">Price:</label>
            <input type="number" name="price" id="price" step="0.01" required>
        </div>

        <div>
            <label for="duration">Duration (in minutes):</label>
            <input type="number" name="duration" id="duration" required>
        </div>
        
        <div>
            <label for="image">Image:</label>
            <input type="file" name="image" id="image">
        </div>
        
        <button type="submit">Create Service</button>
    </form>
</body>
</html>