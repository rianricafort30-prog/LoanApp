public function up(): void
{
Schema::create('payments', function (Blueprint $table) {
$table->id();
$table->foreignId('loan_id')->constrained()->cascadeOnDelete();
$table->date('payment_date');
$table->string('or_no');
$table->string('payee');
$table->decimal('amount', 12, 2);
$table->timestamps();
});
}