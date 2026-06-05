<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            padding: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 2em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 1em;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="file"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1em;
            font-family: inherit;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="file"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .error {
            color: #dc3545;
            font-size: 0.85em;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        button,
        .btn-back {
            padding: 12px 25px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 1em;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-weight: 600;
        }
        
        button[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            flex: 1;
        }
        
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
            text-align: center;
            flex: 1;
            justify-content: center;
        }
        
        .btn-back:hover {
            background: #5a6268;
            text-decoration: none;
        }
    </style>
   
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-plus-circle"></i> Add New Product</h1>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label><i class="fas fa-barcode"></i> Product Code</label>
                <input type="text" name="product_code" value="{{ old('product_code') }}" required placeholder="Enter product code">
                @if ($errors->has('product_code'))
                    <div class="error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('product_code') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label><i class="fas fa-box"></i> Product Name</label>
                <input type="text" name="product_name" value="{{ old('product_name') }}" required placeholder="Enter product name">
                @if ($errors->has('product_name'))
                    <div class="error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('product_name') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label><i class="fas fa-tag"></i> Category</label>
                <input type="text" name="category" value="{{ old('category') }}" required placeholder="Enter category">
                @if ($errors->has('category'))
                    <div class="error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('category') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label><i class="fas fa-money-bill-wave"></i> Price</label>
                <input type="number" name="price" step="0.01" value="{{ old('price') }}" required placeholder="Enter price">
                @if ($errors->has('price'))
                    <div class="error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('price') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label><i class="fas fa-image"></i> Product Image</label>
                <input type="file" name="product_image" accept="image/*">
                @if ($errors->has('product_image'))
                    <div class="error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('product_image') }}</div>
                @endif
            </div>

            <div class="form-actions">
                <button type="submit"><i class="fas fa-save"></i> Add Product</button>
                <a href="{{ route('products.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
            </div>
        </form>
    </div>
</body>
</html>
