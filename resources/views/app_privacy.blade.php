<!DOCTYPE html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ asset('storage/assets') . '/' }}" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />


    @php
        $system_details = system_details();
    @endphp

    <title>{{ $system_details->company_name }} | Privacy Policy</title>

    <meta name="description" content="dsas" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $system_details->logo) }}" />

    @include('management.includes.styles')

</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Layout container -->

            <!-- Content wrapper -->
            <div class="content-wrapper">
                <!-- Content -->

                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="w-100">
                        <!-- Hoverable Table rows -->
                        <div class="card">
                            <h5 class="card-header border-bottom mb-4">Mobile App's privacy and
                                policy</h5>
                            <div class="card-body">
                                <p><b>Effective Date:</b> [2024-06-20]</p>

                                <p>This privacy policy ("Policy") describes how Quran Talent ("we," "us," or "our")
                                    collects, uses, and discloses your information when you use our mobile application
                                    Quran Talent (the "App").</p>

                                <b>Information We Collect</b>

                                <p>We collect several types of information from and about users of our App:</p>

                                <ul>
                                    <li><b>Personal Information:</b> We collect personal information that you voluntarily
                                        provide when you create an account or use certain features of the App,
                                        including:</li>
                                    <ul>
                                        <li>Name</li>
                                        <li>Email address</li>
                                        <li>Phone number (optional)</li>
                                        <li>Location (optional)</li>
                                        <li>Age</li>
                                    </ul>
                                    <li><b>Form Data:</b> We collect data you enter through our forms, including text
                                        fields and dropdowns. This data may include information about your learning
                                        goals and preferences.</li>
                                </ul>

                                <b>How We Use Your Information</b>

                                <p>We use the information we collect to:</p>

                                <ul>
                                    <li>Enable you to create an account and log in.</li>
                                    <li>Facilitate communication between you and your teachers and support staff.</li>
                                    <li>Personalize your learning experience within the App.</li>
                                    <li>Calculate time differences when creating courses.</li>
                                    <li>Send you notifications and reminders.</li>
                                    <li>Improve the App and our services.</li>
                                </ul>

                                <b>Microphone Access</b>

                                <p>To utilize the full functionality of our chat service, we will request access to your
                                    device's microphone. This allows you to participate in voice chat with teachers and
                                    other users. You are not obligated to grant microphone permission; however, some
                                    chat features may be limited without it.</p>

                                <p><b>We do not:</b></p>
                                <ul>
                                    <li>Share your information with any third-party services.</li>
                                </ul>

                                <b>Your Choices</b>

                                <p>You have the following choices regarding your information:</p>

                                <ul>
                                    <li><b>Access and Update:</b> You can access, edit, and correct your personal
                                        information through your account settings.</li>
                                    <li><b>Delete Your Account:</b> You can delete your account at any time. Once you
                                        delete your account, we will delete your information, subject to any legal or
                                        regulatory obligations to retain it.</li>
                                </ul>

                                <b>Security</b>

                                <p>We take the security of your information seriously. We use encryption to protect your
                                    data on our servers and stay up-to-date with the latest security updates. However,
                                    no method of transmission
                                    over the internet or electronic storage is completely secure. Therefore, while we
                                    strive to use commercially acceptable means to protect your information, we cannot
                                    guarantee its absolute security.</p>

                                <b>Changes to this Policy</b>

                                <p>We may update this Policy from time to time. We will notify you of any changes by
                                    sending you a notification through the App. You are advised to review this Policy
                                    periodically for any changes.</p>

                                <b>Contact Us</b>

                                <p>If you have any questions about this Policy, please contact us at:</p>

                                <p>[Insert Contact Information (when available)]</p>

                                <b>Children's Privacy</b>

                                <p>Our App is specifically designed for users of all ages. We are committed to
                                    protecting the privacy of children. We do not knowingly collect personal information
                                    from children under 13. If you are a parent or guardian and you believe your child
                                    has provided us with personal information, please contact us. If we become aware
                                    that we have collected personal information from a child under 13, we will take
                                    steps to delete that information.</p>

                                <b>Compliance with Laws</b>

                                <p>This Policy is made in compliance with relevant data privacy laws and regulations.
                                </p>

                                <p><b>By using the App, you agree to this Policy.</b></p>
                            </div>
                        </div>
                    </div>
                    <!--/ Hoverable Table rows -->
                </div>
                <!-- / Content -->

                <!-- Footer -->
                @include('management.includes.footer')
                <!-- / Footer -->

                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    @include('management.includes.scripts')
    <!-- END GLOBAL MANDATORY SCRIPTS -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    @yield('scripts')

</body>

</html>
