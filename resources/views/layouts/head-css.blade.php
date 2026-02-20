 <!-- App css -->
 @yield('css')
 <link href="{{URL::asset('assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
 <link href="{{URL::asset('assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
 <link href="{{URL::asset('assets/css/app.min.css')}}" rel="stylesheet" type="text/css" />
<style>
/* ===============================
   GLOBAL BUTTON DESIGN SYSTEM
================================ */

/* Base Button */
.btn {
    border-radius: 12px !important;
    font-weight: 600;
    padding: 10px 20px;
    transition: all 0.2s ease-in-out;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* Hover Animation */
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Primary (Main Action) */
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
    border: none !important;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #1e40af, #1e3a8a) !important;
}

/* Success (Create Publisher etc) */
.btn-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
    border: none !important;
}

.btn-success:hover {
    background: linear-gradient(135deg, #218838, #17a589) !important;
}

/* Danger (Delete) */
.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626) !important;
    border: none !important;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #b91c1c, #991b1b) !important;
}

/* Warning (Edit) */
.btn-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706) !important;
    border: none !important;
    color: white !important;
}

.btn-warning:hover {
    background: linear-gradient(135deg, #b45309, #92400e) !important;
}

</style>
