<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification - AgriTrek</title>
    
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* CSS Topographic Pattern */
        .bg-pattern {
            background-color: #0d3320;
            background-image: repeating-radial-gradient( circle at 0 0, transparent 0, #0d3320 20px, transparent 21px, #14482c 22px, transparent 23px );
        }

        /* Floating Circles Animation */
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
            100% { transform: translateY(0px) rotate(360deg); }
        }
        .animate-float {
            animation: float 15s infinite linear;
        }
        .animate-float-delayed {
            animation: float 18s infinite linear;
            animation-delay: 3s;
        }
        
        /* Hide number input arrows */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>
<body class="font-sans antialiased bg-[#0d3320] bg-pattern min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Flash Messages -->
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" class="fixed top-4 right-4 z-50">
        @if(session('status'))
            <div x-show="show" x-transition class="bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div x-show="show" x-transition class="bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3">
                <i class="fas fa-exclamation-circle"></i>
                <span>Please check the code and try again.</span>
            </div>
        @endif
    </div>

    <!-- Background Animated Elements -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-[#1a5c38] rounded-full mix-blend-multiply filter blur-[100px] opacity-70 animate-float pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-[28rem] h-[28rem] bg-[#2d8653] rounded-full mix-blend-multiply filter blur-[100px] opacity-70 animate-float-delayed pointer-events-none"></div>

    <!-- Central Glass Card -->
    <div class="w-full max-w-md bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl shadow-[0_8px_32px_0_rgba(0,0,0,0.3)] p-8 sm:p-12 relative z-10 text-white" data-aos="fade-up" data-aos-duration="800">
        
        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center border border-white/20 shadow-inner">
                <svg class="w-8 h-8 text-[#f5a623]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
            </div>
        </div>

        <div class="text-center mb-10">
            <h2 class="text-2xl font-bold mb-2 tracking-wide">Enter Verification Code</h2>
            <p class="text-[#a3d9b8] text-sm">We sent a 6-digit code to your email</p>
        </div>

        <form id="otp-form" method="POST" action="{{ route('verification.verify') }}" class="space-y-8" x-data="otpHandler()">
            @csrf
            
            <!-- 6 OTP Boxes -->
            <div class="flex justify-between gap-2 sm:gap-3">
                <template x-for="(digit, index) in digits" :key="index">
                    <input type="text" inputmode="numeric" maxlength="1" x-model="digits[index]"
                        @input="handleInput($event, index)"
                        @keydown="handleKeydown($event, index)"
                        @paste="handlePaste($event)"
                        :id="'otp-'+index"
                        class="w-12 h-14 sm:w-14 sm:h-16 text-center text-2xl font-bold rounded-xl border-2 border-white/30 bg-white/10 text-white focus:border-[#f5a623] focus:bg-white/20 focus:outline-none transition-all duration-200 shadow-inner"
                        required>
                </template>
                <!-- Hidden real input for Laravel form submission -->
                <input type="hidden" name="code" :value="digits.join('')">
            </div>
            
            @error('code')
                <p class="text-center text-sm text-red-400 mt-2 bg-red-900/50 py-1 rounded">{{ $message }}</p>
            @enderror

            <!-- Countdown Timer -->
            <div class="text-center text-sm" x-data="timer(59)">
                <template x-if="timeLeft > 0">
                    <p class="text-[#f5a623] font-medium tracking-wide">Resend in <span x-text="formattedTime" class="font-bold"></span></p>
                </template>
                <template x-if="timeLeft === 0">
                    <button type="button" @click="resendOTP()" class="text-[#f5a623] font-bold hover:underline hover:text-yellow-300 transition-all">Resend OTP</button>
                </template>
            </div>

            <!-- Verify Button -->
            <button type="submit" class="w-full bg-[#f5a623] text-[#0d3320] font-bold py-4 rounded-xl shadow-lg hover:-translate-y-1 hover:shadow-2xl hover:bg-yellow-400 transition-all duration-300 text-lg uppercase tracking-wider">
                Verify Code
            </button>
        </form>
        
        <div class="mt-8 text-center">
            <a href="{{ route('login') }}" class="text-sm text-[#a3d9b8] hover:text-white transition-colors group inline-flex items-center">
                <i class="fas fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform"></i> Back to Login
            </a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true });

        // Alpine Component for OTP Inputs
        function otpHandler() {
            return {
                digits: ['', '', '', '', '', ''],
                handleInput(e, index) {
                    const val = e.target.value;
                    // Only allow numbers
                    if (val && !/^\d+$/.test(val)) {
                        this.digits[index] = '';
                        return;
                    }
                    if (val && index < 5) {
                        document.getElementById('otp-' + (index + 1)).focus();
                    }
                    // Auto submit when all 6 digits are filled
                    if (this.digits.join('').length === 6 && index === 5 && val) {
                        setTimeout(() => {
                            document.getElementById('otp-form').submit();
                        }, 400);
                    }
                },
                handleKeydown(e, index) {
                    if (e.key === 'Backspace' && !this.digits[index] && index > 0) {
                        document.getElementById('otp-' + (index - 1)).focus();
                    }
                },
                handlePaste(e) {
                    e.preventDefault();
                    const pastedData = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
                    if (pastedData) {
                        for (let i = 0; i < pastedData.length; i++) {
                            this.digits[i] = pastedData[i];
                        }
                        if (pastedData.length === 6) {
                            setTimeout(() => {
                                document.getElementById('otp-form').submit();
                            }, 400);
                        } else {
                            document.getElementById('otp-' + pastedData.length).focus();
                        }
                    }
                }
            }
        }

        // Alpine Component for Countdown Timer
        function timer(seconds) {
            return {
                timeLeft: seconds,
                init() {
                    this.startTimer();
                },
                startTimer() {
                    let interval = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                        } else {
                            clearInterval(interval);
                        }
                    }, 1000);
                },
                get formattedTime() {
                    let m = Math.floor(this.timeLeft / 60);
                    let s = this.timeLeft % 60;
                    return `0${m}:${s < 10 ? '0' : ''}${s}`;
                },
                resendOTP() {
                    // Logic to actually resend OTP via form or fetch could go here
                    console.log('Resending OTP...');
                    this.timeLeft = 59;
                    this.startTimer();
                }
            }
        }
    </script>
</body>
</html>
