@extends('layout')

@section('title', 'Support Directory - Women Safety Platform')

@section('content')
<style>
    /* No scrolling - fit everything in viewport */
    html, body {
        height: 100vh;
        overflow: hidden;
        margin: 0;
        padding: 0;
    }

    .directory-container {
        height: 100vh;
        padding: 15px;
        display: flex;
        flex-direction: column;
        max-width: 100%;
        margin: 0;
    }

    .directory-header {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        text-align: center;
        position: relative;
        flex-shrink: 0;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .back-button {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(108, 117, 125, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 8px 15px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        gap: 6px;
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.8);
    }

    .back-button:hover {
        background: rgba(108, 117, 125, 0.5);
        color: white;
        transform: translateX(-3px);
        text-decoration: none;
    }

    .directory-title {
        color: white;
        font-size: 1.8rem;
        font-weight: bold;
        margin: 0;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
    }

    .directory-subtitle {
        color: rgba(255, 255, 255, 0.9);
        margin-top: 5px;
        text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.6);
    }

    .filters-section {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(15px);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        flex-shrink: 0;
    }

    .filters-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr auto;
        gap: 15px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        color: white;
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 0.9rem;
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.8);
    }

    .filter-control {
        padding: 8px 12px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.9);
        color: #333;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .filter-btn {
        background: rgba(99, 102, 241, 0.8);
        border: 1px solid rgba(99, 102, 241, 0.5);
        color: white;
        padding: 8px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .filter-btn:hover {
        background: rgba(99, 102, 241, 1);
        transform: translateY(-2px);
    }

    .contacts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 15px;
        flex: 1;
        overflow-y: auto;
        padding-right: 5px;
    }

    .contact-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 12px;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        height: fit-content;
    }

    .contact-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
        background: rgba(255, 255, 255, 0.18);
    }

    .contact-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .contact-name {
        color: white;
        font-size: 1.1rem;
        font-weight: bold;
        margin: 0;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    }

    .type-badge {
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-ngo { background: rgba(34, 197, 94, 0.8); color: white; }
    .badge-police { background: rgba(59, 130, 246, 0.8); color: white; }
    .badge-helpline { background: rgba(251, 191, 36, 0.8); color: #92400e; }
    .badge-legal_aid { background: rgba(139, 92, 246, 0.8); color: white; }
    .badge-medical { background: rgba(239, 68, 68, 0.8); color: white; }

    .contact-info {
        margin-bottom: 12px;
    }

    .contact-detail {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: white;
        font-size: 0.9rem;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);
    }

    .contact-detail strong {
        color: #fbbf24;
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.8);
    }

    .services-box {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 10px;
        margin-top: 10px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .services-text {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.8rem;
        line-height: 1.4;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6);
    }

    .quick-actions {
        display: flex;
        gap: 8px;
        margin-top: 12px;
    }

    .action-btn {
        flex: 1;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .call-btn {
        background: rgba(34, 197, 94, 0.8);
        color: white;
        border: 1px solid rgba(34, 197, 94, 0.5);
    }

    .call-btn:hover {
        background: rgba(34, 197, 94, 1);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .email-btn {
        background: rgba(59, 130, 246, 0.8);
        color: white;
        border: 1px solid rgba(59, 130, 246, 0.5);
    }

    .email-btn:hover {
        background: rgba(59, 130, 246, 1);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }

    /* Custom scrollbar for contacts grid */
    .contacts-grid::-webkit-scrollbar {
        width: 6px;
    }

    .contacts-grid::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }

    .contacts-grid::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
    }

    .contacts-grid::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.5);
    }

    /* Emergency highlight */
    .emergency-highlight {
        background: rgba(239, 68, 68, 0.2);
        border: 2px solid rgba(239, 68, 68, 0.4);
        animation: emergency-glow 2s infinite alternate;
    }

    @keyframes emergency-glow {
        from { box-shadow: 0 0 10px rgba(239, 68, 68, 0.3); }
        to { box-shadow: 0 0 20px rgba(239, 68, 68, 0.6); }
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .directory-container {
            padding: 10px;
        }

        .filters-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .contacts-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .contact-card {
            padding: 15px;
        }

        .directory-title {
            font-size: 1.4rem;
        }

        .quick-actions {
            flex-direction: column;
        }
    }
</style>

<div class="directory-container">
    <!-- Header Section -->
    <div class="directory-header">
        <a href="{{ route('dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Dashboard
        </a>
        
        <div>
            <div style="font-size: 2.5rem; margin-bottom: 10px;">📞</div>
            <h1 class="directory-title">Support Directory</h1>
            <p class="directory-subtitle">Verified NGOs, Police & Emergency Contacts</p>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="filters-section">
        <form method="GET" action="{{ route('support.directory') }}">
            <div class="filters-grid">
                <div class="filter-group">
                    <label for="type">Contact Type</label>
                    <select name="type" id="type" class="filter-control">
                        <option value="">All Types</option>
                        @foreach($types as $key => $label)
                            <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label for="area">Area</label>
                    <select name="area" id="area" class="filter-control">
                        <option value="">All Areas</option>
                        @foreach($areas as $area)
                            <option value="{{ $area }}" {{ request('area') == $area ? 'selected' : '' }}>
                                {{ $area }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label for="search">Search</label>
                    <input type="text" 
                           name="search" 
                           id="search" 
                           class="filter-control" 
                           placeholder="Search organizations..."
                           value="{{ request('search') }}">
                </div>

                <div class="filter-group">
                    <button type="submit" class="filter-btn">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Contacts Grid -->
    <div class="contacts-grid">
        @forelse($contacts as $contact)
            <div class="contact-card {{ $contact->type == 'helpline' ? 'emergency-highlight' : '' }}">
                <div class="contact-header">
                    <h3 class="contact-name">{{ $contact->name }}</h3>
                    <span class="type-badge badge-{{ $contact->type }}">
                        {{ ucfirst(str_replace('_', ' ', $contact->type)) }}
                    </span>
                </div>

                <div class="contact-info">
                    @if($contact->contact_person)
                        <div class="contact-detail">
                            <span>👤</span>
                            <span><strong>Contact:</strong> {{ $contact->contact_person }}</span>
                        </div>
                    @endif

                    <div class="contact-detail">
                        <span>📱</span>
                        <span><strong>Phone:</strong> {{ $contact->formatted_phone }}</span>
                    </div>

                    @if($contact->email)
                        <div class="contact-detail">
                            <span>📧</span>
                            <span><strong>Email:</strong> {{ $contact->email }}</span>
                        </div>
                    @endif

                    <div class="contact-detail">
                        <span>📍</span>
                        <span><strong>Address:</strong> {{ $contact->address }}</span>
                    </div>

                    <div class="contact-detail">
                        <span>⏰</span>
                        <span><strong>Available:</strong> {{ $contact->availability }}</span>
                    </div>
                </div>

                <div class="services-box">
                    <div class="services-text">
                        <strong style="color: #fbbf24;">Services:</strong> {{ $contact->services_offered }}
                    </div>
                </div>

                <div class="quick-actions">
                    <a href="tel:{{ $contact->phone_primary }}" class="action-btn call-btn">
                        <i class="fas fa-phone"></i> Call Now
                    </a>
                    @if($contact->email)
                        <a href="mailto:{{ $contact->email }}" class="action-btn email-btn">
                            <i class="fas fa-envelope"></i> Email
                        </a>
                    @endif
                </div>

                @if($contact->website)
                    <div style="margin-top: 10px; text-align: center;">
                        <a href="{{ $contact->website }}" 
                           target="_blank" 
                           style="color: #fbbf24; text-decoration: none; font-size: 0.8rem; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6);">
                            <i class="fas fa-external-link-alt"></i> Visit Website
                        </a>
                    </div>
                @endif
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                <div style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(15px); border-radius: 15px; padding: 30px; border: 1px solid rgba(255, 255, 255, 0.2);">
                    <div style="font-size: 3rem; margin-bottom: 15px;">🔍</div>
                    <h3 style="color: white; text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);">No contacts found</h3>
                    <p style="color: rgba(255, 255, 255, 0.8); text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);">
                        Try adjusting your filters or search terms
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Emergency Numbers Quick Access -->
    <div style="position: fixed; bottom: 20px; right: 20px; display: flex; flex-direction: column; gap: 10px;">
        <a href="tel:999" 
           style="background: rgba(239, 68, 68, 0.9); color: white; padding: 12px; border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; text-decoration: none; font-weight: bold; box-shadow: 0 4px 20px rgba(239, 68, 68, 0.4); backdrop-filter: blur(10px);">
            999
        </a>
        <a href="tel:109" 
           style="background: rgba(139, 92, 246, 0.9); color: white; padding: 12px; border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; text-decoration: none; font-weight: bold; box-shadow: 0 4px 20px rgba(139, 92, 246, 0.4); backdrop-filter: blur(10px);">
            109
        </a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-submit form when filters change
        const typeFilter = document.getElementById('type');
        const areaFilter = document.getElementById('area');
        
        [typeFilter, areaFilter].forEach(filter => {
            if (filter) {
                filter.addEventListener('change', function() {
                    this.form.submit();
                });
            }
        });

        // Search functionality with debounce
        const searchInput = document.getElementById('search');
        let searchTimeout;
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.form.submit();
                }, 800);
            });
        }

        // Highlight emergency contacts
        const emergencyCards = document.querySelectorAll('.contact-card');
        emergencyCards.forEach(card => {
            const badge = card.querySelector('.type-badge');
            if (badge && badge.textContent.trim().toLowerCase() === 'helpline') {
                card.classList.add('emergency-highlight');
            }
        });

        // Add click-to-call functionality
        const phoneNumbers = document.querySelectorAll('.contact-detail');
        phoneNumbers.forEach(detail => {
            if (detail.textContent.includes('Phone:')) {
                detail.style.cursor = 'pointer';
                detail.addEventListener('click', function() {
                    const phoneText = this.textContent;
                    const phoneMatch = phoneText.match(/[\+\d\-\s]+/);
                    if (phoneMatch) {
                        const cleanPhone = phoneMatch[0].replace(/\s+/g, '').split('/')[0];
                        window.location.href = 'tel:' + cleanPhone;
                    }
                });
            }
        });

        // Show contact count
        const contactCards = document.querySelectorAll('.contact-card').length;
        if (contactCards > 0) {
            const header = document.querySelector('.directory-subtitle');
            header.textContent = `${contactCards} verified organizations ready to help`;
        }
    });
</script>
@endsection