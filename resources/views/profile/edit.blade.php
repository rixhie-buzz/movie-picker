<x-app-layout>
    <style>
        .cinepick-profile-page {
            min-height: 100vh !important;
            background-color: #fffdf7 !important;
            padding: 36px 20px 64px !important;
            box-sizing: border-box !important;
        }
        .cinepick-profile-wrapper {
            width: 100% !important;
            max-width: 720px !important;
            margin: 0 auto !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 24px !important;
        }
        .cinepick-profile-box {
            width: 100% !important;
            max-width: 720px !important;
            min-height: 220px !important;
            margin: 0 auto !important;
            box-sizing: border-box !important;
            background-color: #ffffff !important;
            border: 1px solid #fde68a !important;
            border-radius: 24px !important;
            padding: 32px 36px !important;
            box-shadow: 0 10px 20px -6px rgba(245, 158, 11, 0.08) !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
        }
        .cinepick-profile-box > section,
        .cinepick-profile-box .max-w-xl,
        .cinepick-profile-box .max-w-2xl,
        .cinepick-profile-box section > header,
        .cinepick-profile-box section > form {
            width: 100% !important;
            max-width: 100% !important;
        }
        .cinepick-profile-box h2 {
            font-size: 18px !important;
            font-weight: 800 !important;
            color: #1f2937 !important;
            margin: 0 0 4px 0 !important;
        }
        .cinepick-profile-box header p {
            font-size: 13px !important;
            color: #6b7280 !important;
            margin: 0 0 20px 0 !important;
        }
        .cinepick-profile-box label {
            display: block !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            color: #374151 !important;
            margin-bottom: 6px !important;
        }
        .cinepick-profile-box input[type="text"],
        .cinepick-profile-box input[type="email"],
        .cinepick-profile-box input[type="password"] {
            width: 100% !important;
            max-width: 100% !important;
            height: 44px !important;
            box-sizing: border-box !important;
            padding: 10px 14px !important;
            border-radius: 12px !important;
            border: 1px solid #fde68a !important;
            background-color: #ffffff !important;
            color: #111827 !important;
            font-size: 14px !important;
            outline: none !important;
        }
        .cinepick-profile-box input:focus {
            border-color: #f59e0b !important;
            box-shadow: 0 0 0 3px rgba(254, 243, 199, 0.85) !important;
        }
        .cinepick-profile-box button[type="submit"] {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            height: 36px !important;
            padding: 0 18px !important;
            border-radius: 9999px !important;
            background-color: #fef3c7 !important;
            border: 1px solid #fde68a !important;
            color: #b45309 !important;
            font-size: 13px !important;
            font-weight: 800 !important;
            cursor: pointer !important;
            margin-top: 14px !important;
        }
        .cinepick-profile-box button[type="submit"]:hover {
            background-color: #fde68a !important;
        }
        /* Delete Account button */
        .cinepick-profile-box section > button,
        .cinepick-profile-box section > div > button {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            height: 36px !important;
            padding: 0 18px !important;
            border-radius: 9999px !important;
            background-color: #fef2f2 !important;
            border: 1px solid #fecaca !important;
            color: #dc2626 !important;
            font-size: 13px !important;
            font-weight: 800 !important;
            cursor: pointer !important;
            margin-top: 6px !important;
        }
    </style>

    <div class="cinepick-profile-page">
        <div class="cinepick-profile-wrapper">

            <div class="cinepick-profile-box">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="cinepick-profile-box">
                @include('profile.partials.update-password-form')
            </div>

            <div class="cinepick-profile-box">
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>
</x-app-layout>