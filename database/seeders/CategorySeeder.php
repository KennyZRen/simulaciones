<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder {
    public function run(): void {
        $categories = [
            ['name' => 'Ethical and Professional Standards', 'description' => 'Ethics, Code of Conduct, GIPS'],
            ['name' => 'Quantitative Methods', 'description' => 'Statistics, Probability, Time Value of Money'],
            ['name' => 'Economics', 'description' => 'Micro, Macro, Currency Exchange'],
            ['name' => 'Financial Reporting and Analysis', 'description' => 'Financial Statements, Ratios'],
            ['name' => 'Corporate Finance', 'description' => 'Capital Budgeting, Cost of Capital'],
            ['name' => 'Equity Investments', 'description' => 'Valuation, Markets, Indexes'],
            ['name' => 'Derivative Investments', 'description' => 'Options, Futures, Swaps'],
            ['name' => 'Fixed Income Investments', 'description' => 'Bonds, Duration, Yield'],
            ['name' => 'Alternative Investments', 'description' => 'Real Estate, Hedge Funds, PE'],
            ['name' => 'Portfolio Management', 'description' => 'MPT, CAPM, IPS'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
            ]);
        }
    }
}