@extends('master')

@section('title', 'Register Donor')

@section('content')

<div class="donor-page">

    <div class="page-header">
        <div>
            <h1>Register Food Donor</h1>
            <p>Join AnnaSetu and help reduce food wastage in your community.</p>
        </div>
    </div>

    <div class="donor-card">

        <div class="form-heading">
            <div class="form-icon">
                <i class="fa-solid fa-hand-holding-heart"></i>
            </div>

            <div>
                <h2>Organisation Details</h2>
                <p>Enter your organisation's information below.</p>
            </div>
        </div>

        @if($errors->any())
        <div class="error-box">
            <strong>Please correct the following errors:</strong>

            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('donors.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label for="name">Organisation Name</label>

                    <input type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter organisation name"
                        required>

                    @error('name')
                    <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Organisation Email</label>

                    <input type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="organisation@example.com"
                        required>

                    @error('email')
                    <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Contact Number</label>

                    <input type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Enter phone number"
                        required>

                    @error('phone')
                    <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="address">Full Address</label>

                    <textarea id="address"
                        name="address"
                        rows="3"
                        placeholder="Enter complete organisation address"
                        required>{{ old('address') }}</textarea>

                    @error('address')
                    <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="city">City</label>

                    <input type="text"
                        id="city"
                        name="city"
                        value="{{ old('city') }}"
                        placeholder="Enter city"
                        required>

                    @error('city')
                    <small class="error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="form-footer">
                <a href="{{ route('dashboard') }}" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="submit-btn">
                    <i class="fa-solid fa-check"></i>
                    Register Organisation
                </button>
            </div>

        </form>

    </div>

</div>

<style>
    .donor-page {
        max-width: 1000px;
        margin: auto;
    }

    .page-header {
        margin-bottom: 28px;
    }

    .page-header h1 {
        font-size: 28px;
        font-weight: 700;
        color: #173b30;
        margin: 0 0 8px;
    }

    .page-header p {
        color: #82918a;
        margin: 0;
    }

    .donor-card {
        background: white;
        border: 1px solid #dfe5df;
        border-radius: 14px;
        padding: 30px;
    }

    .form-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-bottom: 24px;
        margin-bottom: 25px;
        border-bottom: 1px solid #edf0ed;
    }

    .form-icon {
        width: 48px;
        height: 48px;
        background: #e6f1eb;
        color: #216b50;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 20px;
    }

    .form-heading h2 {
        margin: 0 0 5px;
        font-size: 18px;
    }

    .form-heading p {
        margin: 0;
        color: #82918a;
        font-size: 13px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        color: #42594e;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dfe5df;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        outline: none;
        background: white;
        color: #173b30;
        transition: 0.2s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #216b50;
        box-shadow: 0 0 0 3px rgba(33, 107, 80, 0.1);
    }

    .form-group textarea {
        resize: vertical;
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #edf0ed;
    }

    .cancel-btn,
    .submit-btn {
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .cancel-btn {
        border: 1px solid #dfe5df;
        color: #53675d;
        background: white;
    }

    .submit-btn {
        border: none;
        background: #216b50;
        color: white;
    }

    .submit-btn:hover {
        background: #174e3b;
    }

    .error-box {
        background: #fef2f2;
        color: #991b1b;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .error-box ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .error {
        color: #dc2626;
        font-size: 12px;
    }

    @media (max-width: 600px) {
        .donor-card {
            padding: 20px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .full-width {
            grid-column: auto;
        }

        .form-footer {
            flex-direction: column-reverse;
        }

        .form-footer button,
        .form-footer a {
            text-align: center;
        }
    }
</style>

@endsection