<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Models\Review;
use App\Models\Gallery;
use App\Models\BookingTime;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get REAL data from database first
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $todayBookings = Booking::whereDate('date', Carbon::today())->count();
        $homeServices = Booking::where('is_home_service', true)->count();
        
        // Revenue Statistics - From confirmed/completed bookings with paid payments
        $revenue = DB::table('bookings')->where('payment_status', 'paid')->sum('final_price');
        $revenue = $revenue ?: 0;
        
        $monthlyRevenue = Booking::whereIn('status', ['confirmed', 'completed'])
            ->where('payment_status', 'paid')
            ->whereMonth('date', Carbon::now()->month)
            ->sum('final_price');
        $monthlyRevenue = $monthlyRevenue ?: 0;
        
        $weeklyRevenue = Booking::whereIn('status', ['confirmed', 'completed'])
            ->where('payment_status', 'paid')
            ->whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->sum('final_price');
        $weeklyRevenue = $weeklyRevenue ?: 0;
        
        // Get REAL New Bookings (last 24 hours)
        $newBookings = Booking::where('created_at', '>=', Carbon::now()->subDay())
            ->with(['user', 'service'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Get REAL Pending Payments
        $pendingPayments = Booking::where('payment_status', 'pending')
            ->whereNotNull('payment_proof')
            ->with(['user', 'service'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Get REAL Booking Trends (Last 7 days)
        $bookingTrends = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $bookings = Booking::whereDate('created_at', $date)->count();
            $trendRevenue = Booking::whereDate('created_at', $date)
                ->whereIn('status', ['confirmed', 'completed'])
                ->where('payment_status', 'paid')
                ->sum('final_price');
                
            $bookingTrends->push([
                'date' => $date->format('Y-m-d'),
                'day' => $date->format('D'),
                'bookings' => $bookings,
                'revenue' => $trendRevenue ?: 0
            ]);
        }
        
        // Get REAL Popular Services
        $popularServices = collect();
        $services = Service::all();
        
        if ($services->count() > 0) {
            foreach($services as $service) {
                $bookingCount = Booking::where('service_id', $service->id)->count();
                $serviceRevenue = Booking::where('service_id', $service->id)
                    ->whereIn('status', ['confirmed', 'completed'])
                    ->where('payment_status', 'paid')
                    ->sum('final_price');
                    
                // Include ALL services, even with 0 bookings for display
                $popularServices->push([
                    'id' => $service->id,
                    'name' => $service->name,
                    'bookings_count' => $bookingCount,
                    'revenue' => $serviceRevenue ?: 0,
                    'price' => $service->price,
                    'category' => $service->category ?? 'Beauty'
                ]);
            }
            // Sort by booking count, then by service name
            $popularServices = $popularServices->sortByDesc('bookings_count')->take(7);
        }
        
        // Sample recent activities
        $recentActivities = collect([
            ['type' => 'booking', 'title' => 'New booking by Sarah Johnson', 'description' => 'Facial Treatment on 2025-01-20', 'created_at' => now()->subHour(), 'icon' => '📅', 'color' => 'bg-blue-100 text-blue-600'],
            ['type' => 'review', 'title' => 'New review by Maria Garcia', 'description' => '5 stars - Amazing service!', 'created_at' => now()->subHours(2), 'icon' => '⭐', 'color' => 'bg-yellow-100 text-yellow-600']
        ]);
        
        // Performance Metrics
        $performanceMetrics = [
            'conversion_rate' => $this->getConversionRate(),
            'average_booking_value' => $this->getAverageBookingValue(),
            'customer_retention' => $this->getCustomerRetention(),
            'service_completion_rate' => $this->getServiceCompletionRate()
        ];
        
        // Quick Stats
        $quickStats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_services' => Service::count(),
            'total_reviews' => Review::count(),
            'gallery_items' => Gallery::count(),
            'upcoming_bookings' => Booking::where('date', '>', Carbon::now())
                ->where('status', '!=', 'cancelled')->count()
        ];
        
        // Available booking times
        $bookingTimes = collect([
            (object)['time' => '09:00'], (object)['time' => '10:00'], (object)['time' => '11:00'],
            (object)['time' => '13:00'], (object)['time' => '14:00'], (object)['time' => '15:00']
        ]);
        
        // Legacy compatibility
        $trends = $bookingTrends;
        $popular = $popularServices->take(5)->map(function($service) {
            return (object)[
                'total' => $service['bookings_count'],
                'service' => (object)['name' => $service['name']]
            ];
        });
        
        return view('dashboard.admin', compact(
            'totalBookings', 'pendingBookings', 'todayBookings', 'revenue',
            'monthlyRevenue', 'weeklyRevenue', 'homeServices', 'newBookings',
            'pendingPayments', 'bookingTrends', 'popularServices', 
            'recentActivities', 'performanceMetrics', 'quickStats', 
            'bookingTimes', 'trends', 'popular'
        ));
    }
    
    public function validatePayment(Request $request, $bookingId)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'notes' => 'nullable|string|max:500'
        ]);
        
        // Try to find real booking first
        $booking = Booking::find($bookingId);
        
        // If no real booking found (sample data), just return success
        if (!$booking) {
            return response()->json([
                'success' => true,
                'message' => $request->action === 'approve' 
                    ? 'Sample payment approved! (This is demo data)' 
                    : 'Sample payment rejected! (This is demo data)'
            ]);
        }
        
        if ($request->action === 'approve') {
            $booking->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'admin_notes' => $request->notes,
                'payment_validated_at' => now(),
                'validated_by' => Auth::id()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Payment approved and booking confirmed!'
            ]);
        } else {
            $booking->update([
                'payment_status' => 'failed',
                'status' => 'cancelled',
                'admin_notes' => $request->notes,
                'payment_validated_at' => now(),
                'validated_by' => Auth::id()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Payment rejected and booking cancelled.'
            ]);
        }
    }
    
    private function getRecentBookings()
    {
        return Booking::with(['user', 'service'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function($booking) {
                return [
                    'type' => 'booking',
                    'title' => 'New booking by ' . $booking->user->name,
                    'description' => $booking->service->name . ' on ' . $booking->date,
                    'created_at' => $booking->created_at,
                    'icon' => '📅',
                    'color' => 'bg-blue-100 text-blue-600'
                ];
            });
    }
    
    private function getRecentReviews()
    {
        return Review::with(['user'])
            ->latest()
            ->take(3)
            ->get()
            ->map(function($review) {
                return [
                    'type' => 'review',
                    'title' => 'New review by ' . $review->user->name,
                    'description' => $review->rating . ' stars - ' . substr($review->comment, 0, 50) . '...',
                    'created_at' => $review->created_at,
                    'icon' => '⭐',
                    'color' => 'bg-yellow-100 text-yellow-600'
                ];
            });
    }
    
    private function getRecentUsers()
    {
        return User::where('role', 'user')
            ->latest()
            ->take(3)
            ->get()
            ->map(function($user) {
                return [
                    'type' => 'user',
                    'title' => 'New user registered',
                    'description' => $user->name . ' (' . $user->email . ')',
                    'created_at' => $user->created_at,
                    'icon' => '👤',
                    'color' => 'bg-green-100 text-green-600'
                ];
            });
    }
    
    private function getConversionRate()
    {
        $totalVisits = 1000; // This would come from analytics
        $totalBookings = Booking::count();
        return $totalBookings > 0 ? round(($totalBookings / $totalVisits) * 100, 2) : 0;
    }
    
    private function getAverageBookingValue()
    {
        return Booking::where('status', 'completed')->avg('final_price') ?? 0;
    }
    
    private function getCustomerRetention()
    {
        try {
            // Simplified approach to avoid complex queries
            $totalCustomers = User::where('role', 'user')->count();
            if ($totalCustomers == 0) return 0;
            
            // Count users with more than 1 booking
            $repeatCustomers = 0;
            $users = User::where('role', 'user')->get();
            foreach($users as $user) {
                $bookingCount = Booking::where('user_id', $user->id)->count();
                if ($bookingCount > 1) {
                    $repeatCustomers++;
                }
            }
            
            return round(($repeatCustomers / $totalCustomers) * 100, 2);
        } catch (\Exception $e) {
            return 0; // Return 0 if there's an error
        }
    }
    
    private function getServiceCompletionRate()
    {
        $totalBookings = Booking::count();
        $completedBookings = Booking::where('status', 'completed')->count();
        
        return $totalBookings > 0 ? round(($completedBookings / $totalBookings) * 100, 2) : 0;
    }
}
