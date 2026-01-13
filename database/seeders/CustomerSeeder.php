<?php

namespace Database\Seeders;
use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    //This defines the run method for the CustomerSeeder class.
    //The run method is where the seeding logic is implemented.
    //Inside the run method, we use the Customer factory to create multiple customers with associated invoices.
    //The hasInvoice method is used to specify the number of invoices to be created for each customer.
    {
        Customer :: factory()
        ->count(25)
        ->hasInvoices(10)
        ->create();

         Customer :: factory()
        ->count(100)
        ->hasInvoices(5)
        ->create();

         Customer :: factory()
        ->count(100)
        ->hasInvoices(2)
        ->create();

          Customer :: factory()
        ->count(5)
        ->create();// no invoices

    }
}
