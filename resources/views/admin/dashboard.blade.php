@extends('admin.layouts')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    html, body {
        height: 100vh;
        overflow: hidden;
    }

    .admin-container {
        height: 100vh;
        padding: 15px;
        display: flex;
        flex-direction: column;
    }

    .admin-header {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        text-align: center;
        flex-shrink: 0;
    }

    .admin-title {
        color: white;
        font-size: 2rem;
        font-weight: bold;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
        margin: 0;
    }

    .admin-subtitle {
        color: rgba(255, 255, 255, 0.9);
        margin-top: 8px;
        text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.6);
    }

    .back-button {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(108, 117, 125, 0.3);
        color: white;
        padding: 8px 15px;
        border-radius: 8px;
        text-decoration: none;
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.8);
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .back-button:hover {
        background: rgba(108, 117, 125, 0.5);
        color: white;
        text-decoration: none;
        transform: translateX(-3px);
    }

    .admin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        flex: 1;
        overflow-y: auto;
    }

    .admin-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(20px);
        border-radius: 15px;
        padding: 25px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        text-align: center;
        height: fit-content;
    }

    .admin-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        background: rgba(255, 255, 255, 0.18);
    }

    .card-icon {
        font-size: 3rem;
        margin-bottom: 15px;
        display: block;
    }

    .card-title {
        color: white;
        font-size: 1.3rem;
        font-weight: bold;
        margin-bottom: 12px;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    }

    .card-description {
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 20px;
        font-size: 0.9rem;
        line-height: 1.4;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);
    }

    .admin-btn {
        background: rgba(99, 102, 241, 0.8);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.5);
        cursor: pointer;
    }

    .admin-btn:hover {
        background: rgba(99, 102, 241, 1);
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
    }

    .btn-reports { background: rgba(34, 197, 94, 0.8); border-color: rgba(34, 197, 94, 0.5); }
    .btn-reports:hover { background: rgba(34, 197, 94, 1); box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4); }

    .btn-directory { background: rgba(139, 92, 246, 0.8); border-color: rgba(139, 92, 246, 0.5); }
    .btn-directory:hover { background: rgba(139, 92, 246, 1); box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4); }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .admin-container {
            padding: 10px;
        }

        .admin-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .admin-header {
            padding: 20px;
            position: relative;
        }

        .back-button {
            position: static;
            margin-bottom: 15px;
            display: inline-block;
        }

        .admin-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="admin-container">
    <!-- Header -->
    <div class="admin-header">
        <a href="{{ route('dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        
        <div>
            <div style="font-size: 3rem; margin-bottom: 15px;">🛡️</div>
            <h1 class="admin-title">Admin Dashboard</h1>
            <p class="admin-subtitle">Women's Safety Platform Management</p>
        </div>
    </div>

    <!-- Admin Management Cards -->
    <div class="admin-grid">
        <!-- Incident Reports Management -->
        <div class="admin-card">
            <span class="card-icon">📋</span>
            <h3 class="card-title">Incident Reports</h3>
            <p class="card-description">
                View, manage, and respond to safety incident reports submitted by users. 
                Flag inappropriate content and update investigation status.
            </p>
            <a href="{{ route('admin.reports.index') }}" class="admin-btn btn-reports">
                <i class="fas fa-clipboard-list"></i> Manage Reports
            </a>
        </div>

        <!-- Support Directory Management -->
        <div class="admin-card">
            <span class="card-icon">📞</span>
            <h3 class="card-title">Support Directory</h3>
            <p class="card-description">
                Add, edit, and verify NGOs, police stations, and emergency contacts. 
                Manage the complete support network directory.
            </p>
            <a href="{{ route('admin.support-contacts.index') }}" class="admin-btn btn-directory">
                <i class="fas fa-address-book"></i> Manage Directory
            </a>
        </div>

        <!-- AI Insights -->
        <div class="admin-card">
            <span class="card-icon">🤖</span>
            <h3 class="card-title">AI Insights</h3>
            <p class="card-description">
                View AI-powered classifications, severity levels, sentiment and keywords for incident reports.
            </p>
            <a href="{{ route('admin.ai.insights') }}" class="admin-btn" style="background:rgba(16,185,129,0.8); border-color:rgba(16,185,129,0.5);">
                <i class="fas fa-brain"></i> AI Insights
            </a>
        </div>
    </div>
</div>

<script>
  (function () {
    function resetButtons() {
      const adminBtns = document.querySelectorAll('.admin-btn');
      adminBtns.forEach(btn => {
        if (btn.dataset.originalHtml) {
          btn.innerHTML = btn.dataset.originalHtml;
        }
        btn.style.pointerEvents = 'auto';
        btn.removeAttribute('aria-busy');
        btn.classList.remove('is-loading');
      });
    }

    document.addEventListener('DOMContentLoaded', function () {
      // Hover effects
      const cards = document.querySelectorAll('.admin-card');
      cards.forEach(card => {
        card.addEventListener('mouseenter', function () {
          this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        card.addEventListener('mouseleave', function () {
          this.style.transform = 'translateY(0) scale(1)';
        });
      });

      // Loading state on navigation buttons
      const adminBtns = document.querySelectorAll('.admin-btn');
      adminBtns.forEach(btn => {
        if (!btn.dataset.originalHtml) {
          btn.dataset.originalHtml = btn.innerHTML;
        }
        btn.addEventListener('click', function () {
          if (this.href && !this.href.includes('#')) {
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            this.style.pointerEvents = 'none';
            this.setAttribute('aria-busy', 'true');
            this.classList.add('is-loading');
          }
        });
      });

      // Ensure clean state on first load
      resetButtons();
    });

    // Restore state when returning via Back/Forward cache
    window.addEventListener('pageshow', function () {
      resetButtons();
    });
  })();
</script>
@endsection