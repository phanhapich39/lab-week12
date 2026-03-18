<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create New Post</title>
    {{-- bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            padding: 0;
            margin: 0;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 2.5rem;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-header {
            margin-bottom: 2rem;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 1rem;
        }

        .form-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-header p {
            color: #666;
            font-size: 0.95rem;
            margin-left: 40px;
        }

        .form-group {
            margin-bottom: 1.8rem;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1rem;
        }

        .form-label i {
            color: #667eea;
            font-size: 1.1rem;
            width: 20px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 1.1rem;
            z-index: 1;
        }

        .textarea-icon {
            position: absolute;
            left: 15px;
            top: 20px;
            color: #667eea;
            font-size: 1.1rem;
            z-index: 1;
        }

        .form-control, .form-select {
            height: 56px;
            padding: 0 1rem 0 45px;
            font-size: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 16px;
            background: white;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            width: 100%;
        }

        textarea.form-control {
            height: auto;
            padding: 15px 1rem 15px 45px;
            resize: vertical;
            min-height: 120px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .form-control::placeholder, .form-select::placeholder {
            color: #aaa;
            font-weight: 300;
        }

        /* Custom styling for select (tags) */
        select[multiple].form-control {
            padding: 12px 1rem 12px 45px;
            height: auto;
            min-height: 120px;
            background-color: white;
        }

        select[multiple].form-control option {
            padding: 10px 15px;
            margin: 2px 0;
            border-radius: 8px;
            font-weight: 400;
        }

        select[multiple].form-control option:checked {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        select[multiple].form-control option:hover {
            background-color: #f0f0f0;
        }

        /* Tag chips styling */
        .tag-hint {
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .tag-badge {
            background: #f0f0f0;
            color: #666;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .tag-badge i {
            color: #667eea;
            font-size: 0.7rem;
        }

        .info-text {
            margin-top: 0.5rem;
            color: #666;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .info-text i {
            color: #667eea;
            font-size: 0.9rem;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 2.5rem;
        }

        .btn {
            flex: 1;
            height: 56px;
            border-radius: 16px;
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }

        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #fb4949;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
        }

        /* Validation styling */
        .form-control.error {
            border-color: #ef4444;
        }

        .error-message {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Responsive design */
        @media (max-width: 576px) {
            .form-card {
                padding: 1.8rem;
            }

            .button-group {
                flex-direction: column;
            }

            .form-header h1 {
                font-size: 1.8rem;
            }

            .form-header p {
                margin-left: 0;
            }
        }

        /* Animation for form elements */
        .form-group {
            animation: fadeIn 0.5s ease-out forwards;
            opacity: 0;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        /* Required field indicator */
        .required::after {
            content: "*";
            color: #ef4444;
            margin-left: 4px;
            font-size: 1.1rem;
        }

        /* Stats badges */
        .field-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.3rem;
        }

        .char-hint {
            color: #999;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h1>
                    <i class="fas fa-pen-fancy"></i>
                    Create New Post
                </h1>
            </div>

            @if($errors->any())
                <div style="background: #fef2f2; border-radius: 16px; padding: 1rem; margin-bottom: 2rem; display: flex; align-items: center; gap: 10px; color: #ef4444;">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Please check the form for errors</span>
                </div>
            @endif

            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="title" class="form-label">
                        <i class="fas fa-heading"></i>
                        <span class="required">Title</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-pencil-alt input-icon"></i>
                        <input type="text" 
                               class="form-control @error('title') error @enderror" 
                               id="title" 
                               name="title" 
                               placeholder="Enter post title" 
                               value="{{ old('title') }}"
                               maxlength="100"
                               required>
                    </div>
                    
                    @error('title')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left"></i>
                        <span class="required">Description</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-quote-right textarea-icon"></i>
                        <textarea class="form-control @error('description') error @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="5" 
                                  placeholder="Write your post content here..."
                                  required>{{ old('description') }}</textarea>
                    </div>
                    
                    @error('description')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tags" class="form-label">
                        <i class="fas fa-tags"></i>
                        Tags
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-tag textarea-icon"></i>
                        <select class="form-control @error('tags') error @enderror" 
                                id="tags" 
                                name="tags[]" 
                                multiple 
                                size="4">
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}" {{ (collect(old('tags'))->contains($tag->id)) ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    @error('tags')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror

                    @error('tags.*')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="button-group">
                    <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Publish Post
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>