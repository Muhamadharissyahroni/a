<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title')</title>

        <style>
            :root {
                --primary: #4C7FBE; /* Biru sekolah yang lebih soft */
                --primary-light: #6B9CDE;
                --primary-dark: #3567A7;
                --secondary: #FFC107; /* Kuning untuk aksen */
                --error: #EF5350;
                --error-light: #FFCDD2;
                --error-dark: #D32F2F;
                --gray-100: #F8F9FA;
                --gray-200: #E9ECEF;
                --gray-300: #DEE2E6;
                --gray-400: #CED4DA;
                --gray-500: #ADB5BD;
                --gray-600: #6C757D;
                --gray-700: #495057;
                --gray-800: #343A40;
                --gray-900: #212529;
            }
            
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Poppins', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 
                            "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                line-height: 1.5;
                -webkit-font-smoothing: antialiased;
                color: var(--gray-800);
                background-color: var(--gray-100);
                background-image: radial-gradient(circle at 10% 20%, rgba(76, 127, 190, 0.1) 0%, rgba(255, 255, 255, 0) 90%);
            }
            
            .dark body {
                color: var(--gray-200);
                background-color: var(--gray-900);
                background-image: radial-gradient(circle at 10% 20%, rgba(76, 127, 190, 0.15) 0%, rgba(0, 0, 0, 0) 90%);
            }
            
            /* Main container */
            .error-container {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 2rem;
                text-align: center;
            }
            
            /* Error content */
            .error-content {
                max-width: 42rem;
                width: 100%;
                background: white;
                border-radius: 1rem;
                padding: 3rem;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 
                            0 10px 10px -5px rgba(0, 0, 0, 0.04);
                position: relative;
                overflow: hidden;
                border: 1px solid var(--gray-200);
                transition: transform 0.3s ease;
            }

            .error-content:hover {
                transform: translateY(-5px);
            }
            
            .dark .error-content {
                background: var(--gray-800);
                border-color: var(--gray-700);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25), 
                            0 10px 10px -5px rgba(0, 0, 0, 0.1);
            }
            
            /* Decorative elements */
            .error-decoration {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 0.5rem;
                background: linear-gradient(90deg, var(--primary), var(--secondary));
            }
            
            .error-icon {
                font-size: 5rem;
                margin-bottom: 1.5rem;
                color: var(--error);
                position: relative;
                display: inline-block;
            }

            .error-icon::after {
                content: '';
                position: absolute;
                width: 100%;
                height: 100%;
                border-radius: 50%;
                background-color: var(--error-light);
                opacity: 0.4;
                top: 0;
                left: 0;
                z-index: -1;
                transform: scale(1.2);
            }
            
            .dark .error-icon::after {
                background-color: var(--error-dark);
                opacity: 0.2;
            }
            
            /* Error code */
            .error-code {
                font-size: 6rem;
                font-weight: 800;
                line-height: 1;
                margin-bottom: 1rem;
                color: var(--error);
                display: inline-block;
                position: relative;
                text-shadow: 3px 3px 0px rgba(0,0,0,0.1);
            }
            
            .dark .error-code {
                color: var(--error-light);
                text-shadow: 3px 3px 0px rgba(0,0,0,0.3);
            }
            
            /* Error message */
            .error-message {
                font-size: 1.75rem;
                font-weight: 600;
                margin-bottom: 1.5rem;
                color: var(--gray-700);
                position: relative;
                display: inline-block;
            }

            .error-message::after {
                content: '';
                position: absolute;
                bottom: -10px;
                left: 50%;
                transform: translateX(-50%);
                width: 50px;
                height: 3px;
                background: var(--secondary);
                border-radius: 3px;
            }
            
            .dark .error-message {
                color: var(--gray-300);
            }
            
            /* Description */
            .error-description {
                font-size: 1.125rem;
                color: var(--gray-600);
                margin-bottom: 2.5rem;
                max-width: 36rem;
                margin-left: auto;
                margin-right: auto;
                line-height: 1.7;
            }
            
            .dark .error-description {
                color: var(--gray-400);
            }
            
            /* Action button */
            .error-action {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.75rem 2rem;
                font-size: 1rem;
                font-weight: 600;
                border-radius: 50px;
                background-color: var(--primary);
                color: white;
                text-decoration: none;
                transition: all 0.3s ease;
                box-shadow: 0 4px 6px rgba(76, 127, 190, 0.3);
                gap: 0.5rem;
                border: none;
                cursor: pointer;
                position: relative;
                overflow: hidden;
            }
            
            .error-action:hover {
                background-color: var(--primary-dark);
                transform: translateY(-3px);
                box-shadow: 0 10px 15px rgba(76, 127, 190, 0.4);
            }
            
            .error-action:focus {
                outline: none;
                box-shadow: 0 0 0 3px rgba(76, 127, 190, 0.5);
            }

            .error-action::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                transition: 0.5s;
            }

            .error-action:hover::before {
                left: 100%;
            }
            
            /* School-themed elements */
            .school-elements {
                position: absolute;
                width: 100%;
                height: 100%;
                top: 0;
                left: 0;
                pointer-events: none;
                z-index: -1;
                opacity: 0.1;
            }

            .pencil-icon {
                position: absolute;
                font-size: 8rem;
                color: var(--secondary);
                bottom: -2rem;
                right: -2rem;
                transform: rotate(-15deg);
            }

            .book-icon {
                position: absolute;
                font-size: 6rem;
                color: var(--primary);
                top: -1rem;
                left: -1rem;
                transform: rotate(15deg);
            }
            
            /* Responsive adjustments */
            @media (max-width: 640px) {
                .error-content {
                    padding: 2rem 1.5rem;
                }
                
                .error-code {
                    font-size: 4rem;
                }
                
                .error-message {
                    font-size: 1.5rem;
                }

                .pencil-icon, .book-icon {
                    display: none;
                }
            }
        </style>
        
        <!-- Poppins font from Google Fonts (lebih playful untuk tema SD) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Font Awesome for icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </head>
    <body class="antialiased">
        <div class="error-container">
            <div class="error-content">
                <div class="school-elements">
                    <i class="fas fa-book-open book-icon"></i>
                    <i class="fas fa-pencil-alt pencil-icon"></i>
                </div>
                <div class="error-decoration"></div>
                <div class="error-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h1 class="error-code">@yield('code')</h1>
                <h2 class="error-message">@yield('message')</h2>
                <p class="error-description">@yield('description', 'Terjadi kesalahan dalam sistem penjadwalan pengambilan ijazah. Silakan coba lagi atau hubungi administrator sekolah.')</p>
                <a href="/" class="error-action">
                    <i class="fas fa-home"></i>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </body>
</html>