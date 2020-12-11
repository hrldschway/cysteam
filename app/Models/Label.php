<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Label extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = ['name'];

    /**
     * Set the appended attributes.
     *
     * @var array
     */
    protected $appends = [
        'gross_profit',
        'sum_cost_of_sales'
    ];

    /**
     * The medicines that belongs to label.
     *
     * @param  string $searchQuery
     * @return void
     */
    public function medicines($searchQuery = '')
    {
        return $this->belongsToMany(Medicine::class)
                    ->withTimestamps()
                    ->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    /**
     * Local scope for searching labels.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchLabels($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    /**
     * Get the sum of gross_profit of medicine that have the current label.
     *
     * @return void
     */
    public function getGrossProfitAttribute($filter = null)
    {
        $total = 0;

        switch(request()->filter) {
            case "yesterday":
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems()->whereDate('created_at', Carbon::yesterday())->sum('gross_profit');
                }
                break;
            case "last7days":
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('gross_profit');
                }
                break;
            case "thismonth":
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('gross_profit');
                }
                break;
            case "lastmonth":
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('gross_profit');
                }
                break;
            case "range":
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems()->whereDate('created_at', '>=' , request()->start)
                    ->whereDate('created_at', '<=' , request()->end)->sum('gross_profit');
                }
                break;
            default:
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems->sum('gross_profit');
                }
                break;
        }

        return $total;
    }

    /**
     * Get the sum of cost_of_sales of medicine that have the current label.
     *
     * @return void
     */
    public function getSumCostOfSalesAttribute()
    {
        $total = 0;

        switch(request()->filter) {
            case "yesterday":
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems()->whereDate('created_at', Carbon::yesterday())->sum('cost_of_sales');
                }
                break;
            case "last7days":
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('cost_of_sales');
                }
                break;
            case "thismonth":
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('cost_of_sales');
                }
                break;
            case "lastmonth":
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('cost_of_sales');
                }
                break;
            case "range":
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems()->whereDate('created_at', '>=' , request()->start)
                    ->whereDate('created_at', '<=' , request()->end)->sum('cost_of_sales');
                }
                break;
            default:
                foreach($this->medicines as $medicine) {
                    $total = $total + $medicine->cartItems->sum('cost_of_sales');
                }
                break;
        }

        return $total;
    }

    /**
     * Local scope for filtering labels by date.
     *
     * @param object $query
     * @param string $filter
     * @return void
     */
    public function scopeFilterByDate($query, $filter = null)
    {
        switch($filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "yesterday":
                $query->whereDate('created_at', Carbon::yesterday());
                break;
            case "last7days":
                $query->whereDate('created_at', '>=', Carbon::now()->subDays(7));
                break;
            case "thismonth":
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
            case "lastmonth":
                $query->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                      ->whereYear('created_at', Carbon::now()->subMonth(1)->year);
                break;
            case "range":
                $query->whereDate('created_at', '>=' , request()->start)
                      ->whereDate('created_at', '<=' , request()->end);
                break;
            default:
                $query->whereDate('created_at', Carbon::now());
                break;
        }
    }
}
