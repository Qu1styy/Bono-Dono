<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promocode;
use App\Models\News;
use App\Models\Review;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user & Test user
        $admin = User::create([
            'name' => 'Администратор',
            'last_name' => 'Bono Dono',
            'email' => 'admin@bonodono.ru',
            'phone' => '+7 (800) 250-33-62',
            'password' => 'admin123',
            'bonus_balance' => 1500,
            'is_admin' => true,
        ]);

        $user = User::create([
            'name' => 'Артём',
            'last_name' => 'Мещеряков',
            'email' => 'artem@example.ru',
            'phone' => '+7 (999) 123-45-67',
            'password' => 'password123',
            'bonus_balance' => 500,
            'is_admin' => false,
        ]);

        // Categories
        $catGirl = Category::create(['name' => 'Девушке', 'slug' => 'devushke']);
        $catMan = Category::create(['name' => 'Мужчине', 'slug' => 'muzhchine']);
        $catTwo = Category::create(['name' => 'Для двоих', 'slug' => 'dlya-dvoih']);
        $catFamily = Category::create(['name' => 'Семье', 'slug' => 'seme']);
        $catKid = Category::create(['name' => 'Ребёнку', 'slug' => 'rebyonku']);
        $catSets = Category::create(['name' => 'Наборы', 'slug' => 'nabory']);

        // Products
        $p1 = Product::create([
            'category_id' => $catTwo->id,
            'title' => 'Лошадиные истории',
            'slug' => 'loshadinye-istorii',
            'subtitle' => 'Конная прогулка',
            'description' => 'Подарите себе и близкому человеку незабываемую прогулку на лошадях. Верховая прогулка на лошадях — это классный способ расслабиться, порадоваться окружающей природе и доброму животному, что везет Вас на себе. Трудно придумать впечатление романтичнее, чем прогулка на лошадях вместе с близким человеком. Конная прогулка проходит в спокойном темпе в сопровождении инструктора, поэтому будет и безопасна и приятна. Лошадь станет Вашим верным другом на все время прогулки верхом!',
            'price' => 3000,
            'image' => 'src/img/horse.png',
            'people_count' => '2 человека',
            'duration' => '60 минут',
            'is_popular' => true,
            'is_promo' => true,
        ]);

        $p2 = Product::create([
            'category_id' => $catSets->id,
            'title' => 'Волшебная сказка',
            'slug' => 'volshebnaya-skazka',
            'subtitle' => 'Подарочный набор впечатлений',
            'description' => 'Универсальный подарочный набор, включающий более 20 впечатлений на выбор получателя: спа-процедуры, мастер-классы, творческие вечера и активный отдых. Получатель сам выбирает то, что ему по душе!',
            'price' => 4500,
            'image' => 'src/img/skazka.png',
            'people_count' => '1–2 человека',
            'duration' => 'по программе',
            'is_popular' => true,
            'is_promo' => false,
        ]);

        $p3 = Product::create([
            'category_id' => $catGirl->id,
            'title' => 'Заветное желание',
            'slug' => 'zavetnoe-zhelanie',
            'subtitle' => 'Романтический вечер и спа',
            'description' => 'Изысканный вечер релаксации, массажа с аромамаслами и чайной церемонией в уютной студии. Идеальный подарок, чтобы выразить самые теплые чувства.',
            'price' => 5200,
            'image' => 'src/img/shine.png',
            'people_count' => '2 человека',
            'duration' => '90 минут',
            'is_popular' => true,
            'is_promo' => true,
        ]);

        $p4 = Product::create([
            'category_id' => $catMan->id,
            'title' => 'Полёт в аэротрубе',
            'slug' => 'polyot-v-aerotrube',
            'subtitle' => 'Экстремальный полёт',
            'description' => 'Ощущение свободного падения без парашюта! Профессиональный инструктор обучит базовым движениям и поможет взлететь на высоту до 10 метров.',
            'price' => 3800,
            'image' => 'src/img/horse.png',
            'people_count' => '1 человек',
            'duration' => '15 минут',
            'is_popular' => false,
            'is_promo' => false,
        ]);

        $p5 = Product::create([
            'category_id' => $catFamily->id,
            'title' => 'Семейный квест',
            'slug' => 'semejnyj-kvest',
            'subtitle' => 'Приключение для всей семьи',
            'description' => 'Увлекательный сюжетный квест с загадками, спецэффектами и атмосферными декорациями. Отличный повод провести время вместе с пользой и азартом.',
            'price' => 4200,
            'image' => 'src/img/skazka.png',
            'people_count' => 'до 4 человек',
            'duration' => '90 минут',
            'is_popular' => false,
            'is_promo' => false,
        ]);

        $p6 = Product::create([
            'category_id' => $catKid->id,
            'title' => 'Шоколадный мастер-класс',
            'slug' => 'shokoladnyj-master-klass',
            'subtitle' => 'Сладкое творчество',
            'description' => 'Ребёнок научится готовить настоящий бельгийский шоколад, конфеты ручной работы с орехами и ягодами, а готовые сладости заберёт с собой в красивой упаковке.',
            'price' => 2600,
            'image' => 'src/img/shine.png',
            'people_count' => '1 ребёнок + родитель',
            'duration' => '60 минут',
            'is_popular' => false,
            'is_promo' => true,
        ]);

        // Promocodes
        Promocode::create([
            'code' => 'BONO15',
            'discount_percent' => 15,
            'is_active' => true,
        ]);

        Promocode::create([
            'code' => 'START',
            'discount_percent' => 10,
            'is_active' => true,
        ]);

        // Reviews
        Review::create([
            'product_id' => $p1->id,
            'user_id' => $user->id,
            'author_name' => 'Артём М.',
            'rating' => 5,
            'text' => 'Подарил девушке на годовщину, прогулка на лошадях превзошла все ожидания! Инструктор очень вежливый, лошади ухоженные и спокойные.',
        ]);

        Review::create([
            'product_id' => $p1->id,
            'user_id' => null,
            'author_name' => 'Екатерина',
            'rating' => 5,
            'text' => 'Безумно красиво и романтично! Фотографии получились просто сказочные. Обязательно повторим весной.',
        ]);

        // News
        News::create([
            'title' => 'График работы в новогодние праздники',
            'content' => '1, 2 и 7 января у пунктов выдачи Bono-Dono выходные дни. Электронные сертификаты на сайте отправляются круглосуточно и без перерывов!',
            'image' => 'src/img/news_img.png',
            'published_at' => now()->subDays(2),
        ]);

        News::create([
            'title' => 'Акция «НЕобычный подарок» — скидка 15%',
            'content' => 'Скидка 15% на популярные наборы впечатлений при заказе онлайн по промокоду BONO15.',
            'image' => 'src/img/news_img.png',
            'published_at' => now()->subDays(5),
        ]);

        News::create([
            'title' => 'Открытие новой локации для конных прогулок',
            'content' => 'Мы расширили маршруты! Теперь доступны лесные тропы с панорамным видом на реку Томь.',
            'image' => 'src/img/news_img.png',
            'published_at' => now()->subDays(10),
        ]);
    }
}
