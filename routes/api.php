use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::post('/update-lokasi', function (Request $request) {
    if (Auth::check()) {
        DB::table('kendaraan')
            ->where('id_kendaraan', Auth::user()->id_kendaraan)
            ->update([
                'latitude' => $request->lat,
                'longitude' => $request->lng
            ]);
        return response()->json(['status' => 'success']);
    }
    return response()->json(['status' => 'unauthorized'], 401);
})->middleware('auth');