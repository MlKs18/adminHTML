1. php artisan make:middleware SetApiLocale
2. Для примера будем работать с категориями, далее все таблицы нужно будет изменить. В начале удаляем с таблицы катеорий
переводимые поля, title, description, в нашем случае. И создаем дополнительную миграцию для таблицы переводов:
   php artisan make:model CategoryTranslation -m
   Schema::create('category_translations', function (Blueprint $table) {
     $table->id();
      $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
     $table->string('locale')->index();
     $table->string('title');
     $table->text('description')->nullable();
     $table->timestamps();
      $table->unique(['category_id', 'locale']);
        });
!!!!!! Не забываем в  DatabaseSeeder закоментировать сидр категорий, так как он не соответствует нновой структуре таблиц
3. 
добавляем модели перводов связь с переводами:
    public function translations()
    {
        return $this->hasMany(CategoryTranslation::class);
    }   

    public function translation()
    {
        return $this->hasOne(CategoryTranslation::class)->where('locale', app()->getLocale());
    } и перводам связь с моделью: 
    protected $fillable = ['locale', 'title', 'description'];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
Теперь тайтл текущего перевода можно получить $category->translation->title
4. 
В фабрику категорий добавляем метод public function configure(): static
{
return $this->afterCreating(function (Category $category) {
$locales = array_keys(config('laravellocalization.supportedLocales'));

            foreach ($locales as $locale) {
                $category->translations()->create([
                    'locale'      => $locale,
                    'title'       => $this->faker->unique()->company(),
                    'description' => $this->faker->paragraphs(3, true),
                ]);
            }
        });
    } после чего можно раскоментировать сидер в датабейсах, при этом, добавим в сидер категорий в начале
$category = Category::create();
$category->translation()->create([
'locale'      => 'ru',
'title'       => 'Автомобили',
'description' => "отечественного и иностранного производства",
]);
$category->translation()->create([
'locale'      => 'en',
'title'       => 'Auto',
'description' => "of domestic and foreign manufacture",
]);
5. Теперь идем в клиент и созаем стор для локалей
6. Также создаем папку плагинс и в ней файл: plugins/axios.js:
   import axios from 'axios'
   import store from '@/store'

const http = axios.create({
baseURL: '/api',
withCredentials: true,
})

http.interceptors.request.use((config) => {
const locale = store.getters['locale/getCurrentLocale'];
config.headers['Accept-Language'] = locale
return config
})

export default http
7. добавь в основной модуль вьюикса export default store;
8. запрос на маршруты с куками теперь должен выглядеть так await http.get(ROUTE_API.csrf, { baseURL: '' });
а в переменной ROUTE_API должны исчезнуть апи

