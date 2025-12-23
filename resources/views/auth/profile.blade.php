@extends('layouts.app')

@section('title', 'My Profile - ' . config('app.name'))

@section('extra_css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
<style>
     :root {
        --primary-color: #667eea;
        --primary-hover: #5a6fd8;
        --secondary-color: #764ba2;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --warning-color: #f59e0b;
        --info-color: #3b82f6;
        --gray-50: #f9fafb;
        --gray-100: #f3f4f6;
        --gray-200: #e5e7eb;
        --gray-300: #d1d5db;
        --gray-400: #9ca3af;
        --gray-500: #6b7280;
        --gray-600: #4b5563;
        --gray-700: #374151;
        --gray-800: #1f2937;
        --gray-900: #111827;
        --white: #ffffff;
        --border-radius: 0.75rem;
        --border-radius-lg: 1rem;
        --border-radius-xl: 1.5rem;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        --gradient-primary: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    }

    .profile-page {
    min-height: 100vh;
    padding: 2rem 1rem;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}
.profile-page .profile-container {
    width: 100%;
    max-width: 1000px;
    background: #fff;
    border-radius: 1.5rem;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
    overflow: hidden;
    position: relative;
}
.profile-page .profile-container::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 6px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.profile-page .profile-header {
    background: linear-gradient(135deg, #f9fafb 0%, #fff 100%);
    padding: 3rem 2rem 2rem;
    text-align: center;
    border-bottom: 1px solid #e5e7eb;
    position: relative;
}
.profile-page .profile-picture-container {
    position: relative;
    display: inline-block;
    margin-bottom: 1.5rem;
}
.profile-page .profile-picture {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 6px solid #fff;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
    transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
    background: #f3f4f6;
}
.profile-page .profile-picture:hover {
    transform: scale(1.05);
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
}
.profile-page .default-avatar {
    width: 150px; height: 150px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex; align-items: center; justify-content: center;
    font-size: 3rem; font-weight: 700;
    border: 6px solid #fff;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
    transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
    text-transform: uppercase;
}
.profile-page .default-avatar:hover {
    transform: scale(1.05);
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
}
.profile-page .profile-status-badge {
    position: absolute;
    bottom: 10px; right: 10px;
    width: 20px; height: 20px; border-radius: 50%;
    background: #10b981;
    border: 3px solid #fff;
    box-shadow: 0 1px 3px 0 rgba(0,0,0,0.1), 0 1px 2px 0 rgba(0,0,0,0.06);
}
.profile-page .profile-header h2 {
    font-size: 2.25rem;
    font-weight: 700;
    color: #111827;
    margin: 0 0 0.5rem;
    letter-spacing: -0.025em;
}
.profile-page .profile-header p {
    color: #4b5563;
    font-size: 1.1rem;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}
.profile-page .profile-content {
    padding: 2rem;
}
.profile-page .profile-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2.5rem;
}
.profile-page .stat-card {
    background: #f9fafb;
    padding: 1.5rem;
    border-radius: 1rem;
    text-align: center;
    border: 1px solid #e5e7eb;
    transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
}
.profile-page .stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
    border-color: #667eea;
}
.profile-page .stat-icon {
    width: 3rem; height: 3rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 0.75rem;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 1.25rem;
    margin: 0 auto 1rem;
}
.profile-page .stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 0.25rem;
}
.profile-page .stat-label {
    color: #4b5563;
    font-size: 0.875rem;
    font-weight: 500;
}
.profile-page .profile-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    margin-bottom: 2.5rem;
}
.profile-page .info-group {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 2rem;
    transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
    position: relative;
    animation: fadeInUp 0.6s ease-out;
}
.profile-page .info-group:hover {
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
    border-color: #d1d5db;
}
.profile-page .info-group h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #111827;
    margin: 0 0 1.5rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #667eea;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.profile-page .section-icon {
    width: 2rem; height: 2rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 0.5rem;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 0.875rem;
}
.profile-page .info-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1rem;
    padding: 0.75rem;
    background: #fff;
    border-radius: 0.75rem;
    border: 1px solid #e5e7eb;
    transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
}
.profile-page .info-item:hover {
    border-color: #d1d5db;
    box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05);
}
.profile-page .info-item:last-child {
    margin-bottom: 0;
}
.profile-page .info-label {
    color: #4b5563;
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    min-width: 120px;
    margin-right: 1rem;
    flex-shrink: 0;
}
.profile-page .info-value {
    color: #111827;
    font-weight: 500;
    flex: 1;
    word-break: break-word;
}
.profile-page .info-value.empty {
    color: #9ca3af;
    font-style: italic;
}
.profile-page .btn-group {
    display: flex;
    gap: 1rem;
    justify-content: center;
    padding: 2rem;
    background: #f9fafb;
    border-top: 1px solid #e5e7eb;
    margin: 2rem -2rem -2rem;
}
.profile-page .btn {
    padding: 0.875rem 2rem;
    border: none;
    border-radius: 0.75rem;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    position: relative;
    overflow: hidden;
    min-width: 160px;
    justify-content: center;
}
.profile-page .btn::before {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}
.profile-page .btn:hover::before {
    left: 100%;
}
.profile-page .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 1px 3px 0 rgba(0,0,0,0.1), 0 1px 2px 0 rgba(0,0,0,0.06);
}
.profile-page .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
}
.profile-page .btn-secondary {
    background: #f3f4f6;
    color: #374151;
    border: 2px solid #d1d5db;
}
.profile-page .btn-secondary:hover {
    background: #e5e7eb;
    border-color: #9ca3af;
    transform: translateY(-1px);
}
.profile-page .alert {
    margin-bottom: 1.5rem;
    padding: 1rem 1.25rem;
    border-radius: 0.75rem;
    font-size: 0.875rem;
    border: 1px solid transparent;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.profile-page .alert-success {
    background: rgba(16,185,129,0.1);
    color: #10b981;
    border-color: rgba(16,185,129,0.2);
}
.profile-page .alert-error {
    background: rgba(239,68,68,0.1);
    color: #ef4444;
    border-color: rgba(239,68,68,0.2);
}
.profile-page .alert-info {
    background: rgba(59,130,246,0.1);
    color: #3b82f6;
    border-color: rgba(59,130,246,0.2);
}
.profile-page .status-active {
    color: #10b981;
}
.profile-page .status-inactive {
    color: #ef4444;
}
.profile-page .role-icon {
    margin-right: 0.5rem;
}
.profile-page .copy-email {
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
}
.profile-page .copy-email:hover {
    color: #667eea;
}
.profile-page .btn:focus-visible {
    outline: 2px solid #667eea;
    outline-offset: 2px;
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px);}
    to   { opacity: 1; transform: translateY(0);}
}
@media (max-width: 768px) {
    .profile-page { padding: 1rem 0.75rem; }
    .profile-page .profile-header { padding: 2rem 1.5rem 1.5rem; }
    .profile-page .profile-header h2 { font-size: 1.875rem; }
    .profile-page .profile-picture,
    .profile-page .default-avatar { width: 120px; height: 120px; }
    .profile-page .default-avatar { font-size: 2.5rem; }
    .profile-page .profile-content { padding: 1.5rem; }
    .profile-page .profile-info { grid-template-columns: 1fr; gap: 1.5rem; }
    .profile-page .info-group { padding: 1.5rem; }
    .profile-page .btn-group { flex-direction: column; padding: 1.5rem; margin: 1.5rem -1.5rem -1.5rem; }
    .profile-page .btn { width: 100%; }
    .profile-page .info-item { flex-direction: column; align-items: flex-start; }
    .profile-page .info-label { margin-bottom: 0.25rem; margin-right: 0; min-width: auto; }
}
@media (max-width: 480px) {
    .profile-page { padding: 0.5rem 0.5rem; }
    .profile-page .profile-header { padding: 1.5rem 1rem; }
    .profile-page .profile-header h2 { font-size: 1.5rem; }
    .profile-page .profile-picture,
    .profile-page .default-avatar { width: 100px; height: 100px; }
    .profile-page .default-avatar { font-size: 2rem; }
    .profile-page .profile-content { padding: 1rem; }
    .profile-page .info-group { padding: 1rem; }
    .profile-page .profile-stats { grid-template-columns: 1fr; }
    .profile-page .btn-group { padding: 1rem; margin: 1rem -1rem -1rem; }
}
html { scroll-behavior: smooth; }
</style>
@endsection

@section('content')
<div class="profile-page">
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-picture-container">
                <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('storage/images/default-avt.png') }}" alt="Profile Picture" class="profile-picture">
                <div class="profile-status-badge" title="Active User"></div>
            </div>
            <h2>{{ Auth::user()->name ?? Auth::user()->username }}</h2>
            <p>
                <i class="fas fa-calendar-alt"></i>
                Member since {{ Auth::user()->created_at->format('F Y') }}
            </p>
        </div>
        
        @if(session('success'))
            <div class="profile-content">
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="profile-content">
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <div class="profile-content">
            <!-- Blog Profile Statistics -->
            <div class="profile-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-pen-nib"></i>
                    </div>
                    <div class="stat-value">{{ $posts_count ?? 0 }}</div>
                    <div class="stat-label">Posts Published</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Comments Written</div>
                </div>
            </div>

            <!-- Profile Information -->
            <div class="profile-info">
                <div class="info-group">
                    <h3>
                        <span class="section-icon">
                            <i class="fas fa-user"></i>
                        </span>
                        Account Information
                    </h3>
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value {{ !Auth::user()->email ? 'empty' : '' }}">
                            {{ Auth::user()->email ?? 'Not provided' }}
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">First Name</span>
                        <span class="info-value {{ !Auth::user()->first_name ? 'empty' : '' }}">
                            {{ Auth::user()->first_name ?? 'Not provided' }}
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Last Name</span>
                        <span class="info-value {{ !Auth::user()->last_name ? 'empty' : '' }}">
                            {{ Auth::user()->last_name ?? 'Not provided' }}
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Account Status</span>
                        <span class="info-value">
                            @if (Auth::user()->is_active ?? true)
                                <i class="fas fa-check-circle status-active"></i> Active
                            @else
                                <i class="fas fa-times-circle status-inactive"></i> Inactive
                            @endif
                        </span>
                    </div>
                </div>
                <div class="info-group">
                    <h3>
                        <span class="section-icon">
                            <i class="fas fa-id-card"></i>
                        </span>
                        More Information
                    </h3>
                    {{-- Optional Bio Field --}}
                    @if(Auth::user()->bio)
                    <div class="info-item">
                        <span class="info-label">Bio</span>
                        <span class="info-value">{{ Auth::user()->bio }}</span>
                    </div>
                    @endif
                    <div class="info-item">
                        <span class="info-label">Joined</span>
                        <span class="info-value">
                            <i class="fas fa-calendar-plus role-icon"></i>
                            {{ Auth::user()->created_at ? Auth::user()->created_at->format('F d, Y') : '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="btn-group mb-4 w-95 mx-auto">
            <a href="{{ route('auth.profile') }}" class="btn btn-primary">
                <i class="fas fa-edit"></i>
                Edit Profile
            </a>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                <i class="fas fa-blog"></i>
                Back to Posts
            </a>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enhanced interactions and animations
        const infoItems = document.querySelectorAll('.info-item');
        const statCards = document.querySelectorAll('.stat-card');
        
        // Add hover effects to info items
        infoItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
        });
        
        // Add click effects to stat cards
        statCards.forEach(card => {
            card.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
        
        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    alert.remove();
                }, 300);
            }, 5000);
        });
        
        // Enhanced mobile interactions
        if ('ontouchstart' in window || navigator.maxTouchPoints > 0) {
            const interactiveElements = document.querySelectorAll('.btn, .stat-card, .profile-picture, .default-avatar');
            
            interactiveElements.forEach(element => {
                element.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.98)';
                });
                
                element.addEventListener('touchend', function() {
                    this.style.transform = '';
                });
            });
        }
        
        // Intersection Observer for animations
        if ('IntersectionObserver' in window) {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            // Observe profile sections
            document.querySelectorAll('.info-group, .stat-card').forEach(section => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(20px)';
                section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(section);
            });
        }
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // E key to edit profile
            if (e.key === 'e' && e.ctrlKey) {
                e.preventDefault();
                const editBtn = document.querySelector('a[href*="profile.edit"]');
                if (editBtn) {
                    editBtn.click();
                }
            }
            
            // H key to go to posts (blog)
            if (e.key === 'h' && e.ctrlKey) {
                e.preventDefault();
                const postsBtn = document.querySelector('a[href*="posts"]');
                if (postsBtn) {
                    postsBtn.click();
                }
            }
        });
        
        // Copy email to clipboard functionality
        const emailElement = document.querySelector('.info-item .info-value');
        if (emailElement && emailElement.textContent.trim() !== 'Not provided') {
            emailElement.style.cursor = 'pointer';
            emailElement.title = 'Click to copy email';
            
            emailElement.addEventListener('click', function() {
                const email = this.textContent.trim();
                navigator.clipboard.writeText(email).then(() => {
                    // Show temporary success message
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-check" style="color: var(--success-color);"></i> Copied!';
                    setTimeout(() => {
                        this.innerHTML = originalText;
                    }, 2000);
                }).catch(() => {
                    console.log('Failed to copy email');
                });
            });
        }
        
        // Profile picture upload preview (if edit functionality is added)
        const profilePicture = document.querySelector('.profile-picture, .default-avatar');
        if (profilePicture) {
            profilePicture.addEventListener('click', function() {
                // Add a subtle animation to indicate interactivity
                this.style.animation = 'pulse 0.5s ease-in-out';
                setTimeout(() => {
                    this.style.animation = '';
                }, 500);
            });
        }
    });

    // Add pulse animation for profile picture
    const style = document.createElement('style');
    style.textContent = `
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    `;
    document.head.appendChild(style);
</script>
@endsection