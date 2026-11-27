
<nav class="top-navbar">

    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>

        <input type="text"
               placeholder="Search donations, requests...">

        <span class="search-shortcut">⌘ K</span>
    </div>

    <div class="nav-actions">

        <button class="nav-icon" title="Help">
            <i class="fa-regular fa-circle-question"></i>
        </button>

        <button class="nav-icon notification" title="Notifications">
            <i class="fa-regular fa-bell"></i>
            <span></span>
        </button>

        <div class="nav-user">
            <div class="nav-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>

            <span>{{ auth()->user()->name }}</span>

            <i class="fa-solid fa-chevron-down"></i>
        </div>

    </div>

</nav>

<style>
    .top-navbar {
        height: 79px;
        background: white;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 38px;
    }

    .search-box {
        width: 525px;
        max-width: 60%;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background: #f7f9f7;
        border: 1px solid var(--border);
        border-radius: 10px;
        color: var(--muted);
    }

    .search-box input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: 14px;
        color: var(--text);
        min-width: 0;
    }

    .search-shortcut {
        font-size: 11px;
        border: 1px solid var(--border);
        padding: 4px 7px;
        border-radius: 5px;
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 22px;
    }

    .nav-icon {
        border: none;
        background: transparent;
        color: #61796d;
        font-size: 19px;
        cursor: pointer;
        position: relative;
    }

    .notification span {
        width: 7px;
        height: 7px;
        position: absolute;
        top: 0;
        right: 0;
        background: #f4a340;
        border-radius: 50%;
    }

    .nav-user {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: #52695d;
    }

    .nav-avatar {
        width: 38px;
        height: 38px;
        background: #f4c77f;
        color: var(--primary-dark);
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-weight: 600;
        font-size: 12px;
    }

    @media (max-width: 600px) {
        .top-navbar {
            padding: 0 16px;
        }

        .search-box {
            max-width: 55%;
        }

        .nav-actions {
            gap: 12px;
        }

        .nav-user span,
        .nav-user > i {
            display: none;
        }
    }
</style>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
