<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $movies = [

            ['title'=>'Interstellar','author'=>'Christopher Nolan','genre'=>'Sci-Fi','rating'=>9.0,'image'=>'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg'],
            ['title'=>'Inception','author'=>'Christopher Nolan','genre'=>'Action','rating'=>8.8,'image'=>'https://image.tmdb.org/t/p/w500/9gk7adHYeDvHkCSEqAvQNLV5Uge.jpg'],
            ['title'=>'The Dark Knight','author'=>'Christopher Nolan','genre'=>'Action','rating'=>9.1,'image'=>'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg'],
            ['title'=>'Avatar','author'=>'James Cameron','genre'=>'Fantasy','rating'=>7.9,'image'=>'https://image.tmdb.org/t/p/w500/kyeqWdyUXW608qlYkRqosgbbJyK.jpg'],
            ['title'=>'Titanic','author'=>'James Cameron','genre'=>'Drama','rating'=>8.0,'image'=>'https://image.tmdb.org/t/p/w500/9xjZS2rlVxm8SFx8kPC3aIGCOYQ.jpg'],
            ['title'=>'The Matrix','author'=>'Wachowski Sisters','genre'=>'Sci-Fi','rating'=>8.7,'image'=>'https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg'],
            ['title'=>'Joker','author'=>'Todd Phillips','genre'=>'Thriller','rating'=>8.4,'image'=>'https://image.tmdb.org/t/p/w500/udDclJoHjfjb8Ekgsd4FDteOkCU.jpg'],
            ['title'=>'Avengers: Endgame','author'=>'Anthony Russo','genre'=>'Action','rating'=>8.5,'image'=>'https://image.tmdb.org/t/p/w500/or06FN3Dka5tukK1e9sl16pB3iy.jpg'],
            ['title'=>'Fight Club','author'=>'David Fincher','genre'=>'Drama','rating'=>8.8,'image'=>'https://image.tmdb.org/t/p/w500/bptfVGEQuv6vDTIMVCHjJ9Dz8PX.jpg'],
            ['title'=>'Pulp Fiction','author'=>'Quentin Tarantino','genre'=>'Crime','rating'=>8.9,'image'=>'https://image.tmdb.org/t/p/w500/d5iIlFn5s0ImszYzBPb8JPIfbXD.jpg'],
            ['title'=>'Forrest Gump','author'=>'Robert Zemeckis','genre'=>'Drama','rating'=>8.8,'image'=>'https://image.tmdb.org/t/p/w500/arw2vcBveWOVZr6pxd9XTd1TdQa.jpg'],
            ['title'=>'The Shawshank Redemption','author'=>'Frank Darabont','genre'=>'Drama','rating'=>9.3,'image'=>'https://image.tmdb.org/t/p/w500/q6y0Go1tsGEsmtFryDOJo3dEmqu.jpg'],
            ['title'=>'Gladiator','author'=>'Ridley Scott','genre'=>'Action','rating'=>8.5,'image'=>'https://image.tmdb.org/t/p/w500/ty8TGRuvJLPUmAR1H1nRIsgwvim.jpg'],
            ['title'=>'The Godfather','author'=>'Francis Ford Coppola','genre'=>'Crime','rating'=>9.2,'image'=>'https://image.tmdb.org/t/p/w500/3bhkrj58Vtu7enYsRolD1fZdja1.jpg'],
            ['title'=>'The Godfather Part II','author'=>'Francis Ford Coppola','genre'=>'Crime','rating'=>9.0,'image'=>'https://image.tmdb.org/t/p/w500/hek3koDUyRQk7FIhPXsa6mT2Zc3.jpg'],
            ['title'=>'Django Unchained','author'=>'Quentin Tarantino','genre'=>'Western','rating'=>8.4,'image'=>'https://image.tmdb.org/t/p/w500/7oWY8VDWW7thTzWh3OKYRkWUlD5.jpg'],
            ['title'=>'Whiplash','author'=>'Damien Chazelle','genre'=>'Drama','rating'=>8.5,'image'=>'https://image.tmdb.org/t/p/w500/7fn624j5lj3xTme2SgiLCeuedmO.jpg'],
            ['title'=>'The Prestige','author'=>'Christopher Nolan','genre'=>'Mystery','rating'=>8.5,'image'=>'https://image.tmdb.org/t/p/w500/5MXyQfz8xUP3dIFPTubhTsbFY6N.jpg'],
            ['title'=>'Parasite','author'=>'Bong Joon-ho','genre'=>'Thriller','rating'=>8.6,'image'=>'https://image.tmdb.org/t/p/w500/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg'],
            ['title'=>'1917','author'=>'Sam Mendes','genre'=>'War','rating'=>8.3,'image'=>'https://image.tmdb.org/t/p/w500/iZf0KyrE25z1sage4SYFLCCrMi9.jpg'],
            ['title'=>'The Batman','author'=>'Matt Reeves','genre'=>'Action','rating'=>8.0,'image'=>'https://image.tmdb.org/t/p/w500/74xTEgt7R36Fpooo50r9T25onhq.jpg'],
            ['title'=>'Doctor Strange','author'=>'Scott Derrickson','genre'=>'Fantasy','rating'=>7.5,'image'=>'https://image.tmdb.org/t/p/w500/uGBVj3bEbCoZbDjjl9wTxcygko1.jpg'],
            ['title'=>'Iron Man','author'=>'Jon Favreau','genre'=>'Action','rating'=>7.9,'image'=>'https://image.tmdb.org/t/p/w500/78lPtwv72eTNqFW9COBYI0dWDJa.jpg'],
            ['title'=>'Spider-Man: No Way Home','author'=>'Jon Watts','genre'=>'Action','rating'=>8.3,'image'=>'https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg'],
            ['title'=>'Black Panther','author'=>'Ryan Coogler','genre'=>'Action','rating'=>7.3,'image'=>'https://image.tmdb.org/t/p/w500/uxzzxijgPIY7slzFvMotPv8wjKA.jpg'],
            ['title'=>'The Lion King','author'=>'Roger Allers','genre'=>'Animation','rating'=>8.5,'image'=>'https://image.tmdb.org/t/p/w500/sKCr78MXSLixwmZ8DyJLrpMsd15.jpg'],
            ['title'=>'Frozen','author'=>'Chris Buck','genre'=>'Animation','rating'=>7.4,'image'=>'https://image.tmdb.org/t/p/w500/kgwjIb2JDHRhNk13lmSxiClFjVk.jpg'],
            ['title'=>'Toy Story','author'=>'John Lasseter','genre'=>'Animation','rating'=>8.3,'image'=>'https://image.tmdb.org/t/p/w500/uXDfjJbdP4ijW5hWSBrPrlKpxab.jpg'],
            ['title'=>'Cars','author'=>'John Lasseter','genre'=>'Animation','rating'=>7.1,'image'=>'https://image.tmdb.org/t/p/w500/qa6HCwP4Z15l3hpsASz3auugEW6.jpg'],
            ['title'=>'Up','author'=>'Pete Docter','genre'=>'Animation','rating'=>8.3,'image'=>'https://image.tmdb.org/t/p/w500/vpbaStTMt8qqXaEgnOR2EE4DNJk.jpg'],
            ['title'=>'Coco','author'=>'Lee Unkrich','genre'=>'Animation','rating'=>8.4,'image'=>'https://image.tmdb.org/t/p/w500/gGEsBPAijhVUFoiNpgZXqRVWJt2.jpg'],
            ['title'=>'Top Gun: Maverick','author'=>'Joseph Kosinski','genre'=>'Action','rating'=>8.4,'image'=>'https://image.tmdb.org/t/p/w500/62HCnUTziyWcpDaBO2i1DX17ljH.jpg'],
            ['title'=>'Mad Max: Fury Road','author'=>'George Miller','genre'=>'Action','rating'=>8.1,'image'=>'https://image.tmdb.org/t/p/w500/hA2ple9q4qnwxp3hKVNhroipsir.jpg'],
            ['title'=>'John Wick','author'=>'Chad Stahelski','genre'=>'Action','rating'=>7.9,'image'=>'https://image.tmdb.org/t/p/w500/fZPSd91yGE9fCcCe6OoQr6E3Bev.jpg'],
            ['title'=>'Shutter Island','author'=>'Martin Scorsese','genre'=>'Thriller','rating'=>8.2,'image'=>'https://image.tmdb.org/t/p/w500/4GDy0PHYX3VRXUtwK5ysFbg3kEx.jpg'],
            ['title'=>'The Wolf of Wall Street','author'=>'Martin Scorsese','genre'=>'Drama','rating'=>8.2,'image'=>'https://image.tmdb.org/t/p/w500/34m2tygAYBGqA9MXKhRDtzYd4MR.jpg'],
            ['title'=>'Se7en','author'=>'David Fincher','genre'=>'Thriller','rating'=>8.6,'image'=>'https://image.tmdb.org/t/p/w500/6yoghtyTpznpBik8EngEmJskVUO.jpg'],
            ['title'=>'The Green Mile','author'=>'Frank Darabont','genre'=>'Drama','rating'=>8.6,'image'=>'https://image.tmdb.org/t/p/w500/velWPhVMQeQKcxggNEU8YmIo52R.jpg'],
            ['title'=>'La La Land','author'=>'Damien Chazelle','genre'=>'Musical','rating'=>8.0,'image'=>'https://image.tmdb.org/t/p/w500/uDO8zWDhfWwoFdKS4fzkUJt0Rf0.jpg'],
            ['title'=>'Oppenheimer','author'=>'Christopher Nolan','genre'=>'Drama','rating'=>8.7,'image'=>'https://image.tmdb.org/t/p/w500/ptpr0kGAckfQkJeJIt8st5dglvd.jpg']

        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }
}