<?php
namespace App\Http\Controllers;
use App\Models\{Accountability,Asset,Budget,Income,Rkas,Unit};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    public function dashboard(){
        $budgets=Budget::with('unit')->where('fiscal_year',now()->year)->get();
        return view('finance.dashboard',['budgets'=>$budgets,'ceiling'=>$budgets->sum('ceiling'),'realization'=>$budgets->sum('realization'),'income'=>Income::whereMonth('date',now()->month)->sum('amount'),'pending'=>Accountability::where('status','submitted')->count(),'rkasPending'=>Rkas::whereIn('status',['submitted','review'])->count()]);
    }
    public function budgets(){ $budgets=Budget::with('unit')->orderBy('fiscal_year','desc')->paginate(15); return view('finance.budgets',compact('budgets')); }
    public function storeBudget(Request $r){$data=$r->validate(['unit_id'=>'required|exists:units,id','fiscal_year'=>'required|integer|min:2020|max:2100','category'=>'required|string|max:120','ceiling'=>'required|numeric|min:0']);Budget::create($data+['realization'=>0]);return back()->with('success','Pagu anggaran berhasil ditambahkan.');}
    public function rkas(){return view('finance.rkas',['items'=>Rkas::with('unit')->latest()->paginate(15),'units'=>Unit::where('is_active',true)->get()]);}
    public function storeRkas(Request $r){$data=$r->validate(['unit_id'=>'required|exists:units,id','fiscal_year'=>'required|integer','title'=>'required|string|max:180','total_amount'=>'required|numeric|min:0','notes'=>'nullable|string']);Rkas::create($data+['status'=>'draft']);return back()->with('success','Draft RKAS berhasil dibuat.');}
    public function submitRkas(Rkas $rkas){abort_unless($rkas->status==='draft',403);$rkas->update(['status'=>'submitted','submitted_at'=>now()]);return back()->with('success','RKAS diajukan untuk pemeriksaan.');}
    public function accountability(){return view('finance.accountability',['items'=>Accountability::with('unit')->latest()->paginate(20)]);}
    public function storeAccountability(Request $r){$data=$r->validate(['unit_id'=>'required|exists:units,id','period_month'=>'required|integer|between:1,12','period_year'=>'required|integer','type'=>'required|in:FPA,LKH','notes'=>'nullable|string']);Accountability::create($data+['status'=>'submitted','submitted_at'=>now()]);return back()->with('success','Pengajuan berhasil dicatat.');}
    public function income(){return view('finance.income',['items'=>Income::with('unit')->latest('date')->paginate(20),'units'=>Unit::where('is_active',true)->get()]);}
    public function storeIncome(Request $r){$data=$r->validate(['date'=>'required|date','category'=>'required|string|max:100','description'=>'nullable|string|max:255','amount'=>'required|numeric|min:1','unit_id'=>'nullable|exists:units,id','source_reference'=>'nullable|string|max:100']);Income::create($data+['created_by'=>$r->user()?->id]);return back()->with('success','Pendapatan berhasil dicatat.');}
    public function assets(){return view('finance.assets',['items'=>Asset::with('unit')->latest()->paginate(20)]);}
    public function reports(){return view('finance.reports');}
}
