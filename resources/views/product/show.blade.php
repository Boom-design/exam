<!DOCTYPE html>
<html>
<head>
    <title>View Product</title>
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
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            padding: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 2.2em;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 15px;
        }
        
        .detail {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .detail:last-of-type {
            border-bottom: none;
        }
        
        .label {
            font-weight: 600;
            color: #667eea;
            font-size: 1.05em;
        }
        
        .value {
            color: #333;
            font-size: 1.1em;
        }
        
        .product-image {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            text-align: center;
        }
        
        .product-image .label {
            margin-bottom: 15px;
            display: block;
        }
        
        .product-image img {
            max-width: 300px;
            max-height: 300px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .actions {
            display: flex;
            gap: 10px;
            margin-top: 40px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 1em;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: white;
            flex: 1;
            justify-content: center;
        }
        
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4);
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
            flex: 1;
            justify-content: center;
        }
        
        .btn-back:hover {
            background: #5a6268;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            flex: 1;
            justify-content: center;
        }
        
        .btn-delete:hover {
            background: #c82333;
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
    </style>
    
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-info-circle"></i> Product Details</h1>

        <div class="detail">
            <div class="label"><i class="fas fa-barcode"></i> Product Code:</div>
            <div class="value">{{ $product->product_code }}</div>
        </div>

        <div class="detail">
            <div class="label"><i class="fas fa-box"></i> Product Name:</div>
            <div class="value">{{ $product->product_name }}</div>
        </div>

        <div class="detail">
            <div class="label"><i class="fas fa-tag"></i> Category:</div>
            <div class="value">{{ $product->category }}</div>
        </div>

        <div class="detail">
            <div class="label"><i class="fas fa-money-bill-wave"></i> Price:</div>
            <div class="value">₱ {{ number_format($product->price, 2) }}</div>
        </div>

        @if ($product->product_image)
            <div class="product-image">
                <div class="label"><i class="fas fa-image"></i> Product Image:</div>
                <img src="{{ asset('uploads/' . $product->product_image) }}" alt="Product Image">
            </div>
        @endif

        <div class="actions">
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-edit"><i class="fas fa-edit"></i> Edit</a>
            <a href="{{ route('products.index') }}" class="btn btn-back"><i class="fas fa-arrow-left"></i> Back</a>
            <form method="POST" action="{{ route('products.destroy', $product->id) }}" style="display:flex;flex:1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete" style="flex:1; justify-content: center;" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i> Delete</button>
            </form>
        </div>
    </div>
</body>
</html>
