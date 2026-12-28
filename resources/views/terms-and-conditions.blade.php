@extends('layouts.app')

@section('title', 'Terms & Conditions - YummLog')

@section('description', 'Terms and conditions for YummLog Users.')

@section('keywords', 'YummLog terms, YummLog Conditions, Terms and Conditions YummLog, YummLog')

@section('content')
    <main class="container py-5">
        <div class="mx-auto panel p-4 slide-in" style="max-width: 900px;">
            <h3 class="h3 text-center mb-4">Terms & Conditions</h3>

            <p>Welcome to YummLog. By creating an account and using our platform, you agree to the following Terms & Conditions.</p>

            <h6 class="mt-2">1. Account Registration</h6>
            <p>Users must provide accurate and complete information during registration. Users are responsible for maintaining the security of their accounts.</p>

            <h6 class="mt-2">2. User Content</h6>
            <p>Users are responsible for the content, descriptions, captions and images they create or share on YummLog. Content must not be illegal, harmful, abusive or infringe the rights of others.</p>

            <h6 class="mt-2">3. AI-Generated Images</h6>
            <p>YummLog allows users to generate images using AI technology. Generated images may not always be accurate or suitable for every purpose. Users are responsible for how they use and share generated images.</p>

            <h6 class="mt-2">4. Public Content</h6>
            <p>Images shared publicly may be visible to other users and visitors of YummLog. Users should avoid sharing personal or confidential information.</p>

            <h6 class="mt-2">5. Prohibited Activities</h6>
            <p>Users must not misuse the platform, upload inappropriate content, attempt unauthorized access or interfere with the operation of YummLog.</p>

            <h6 class="mt-2">6. Account Restrictions</h6>
            <p>YummLog administrators may restrict or deactivate accounts that violate these terms.</p>

            <h6 class="mt-2">7. Changes to Terms</h6>
            <p>YummLog reserves the right to update these Terms & Conditions when necessary. Continued use of the platform constitutes acceptance of applicable updated terms.</p>

            <h6 class="mt-2">8. Contact</h6>
            <p>For questions regarding these Terms & Conditions, please contact the YummLog administration team.</p>

            <p class="text-center small mt-4 mb-0">Want to join YummLog? <a href="{{ route('register') }}">Register</a></p>
        </div>
    </main>
@endsection