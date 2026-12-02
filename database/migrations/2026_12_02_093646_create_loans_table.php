public function up(): void
{
Schema::create('loans', function (Blueprint $table) {
$table->id();
$table->foreignId('debtor_id')->constrained()->cascadeOnDelete();
$table->string('type');
$table->unsignedInteger('terms');
$table->decimal('principal', 12, 2);
$table->timestamps();
});
}