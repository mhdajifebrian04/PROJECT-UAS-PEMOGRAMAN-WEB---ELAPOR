public function up()
{
    Schema::table('reports', function (Blueprint $table) {
        $table->string('file_pendukung')->nullable()->after('deskripsi');
    });
}
