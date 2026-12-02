public function up(): void
{
Schema::create('debtors', function (Blueprint $table) {
$table->id();
$table->string('name');
$table->string('address');
$table->string('phone');
$table->decimal('credit_limit', 12, 2);
$table->timestamps();
});
}