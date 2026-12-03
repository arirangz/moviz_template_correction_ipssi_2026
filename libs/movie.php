<?php

function getMovies():array
{
    $movies = [
        ["title" => "Inception", "release_date" => 2010, "summary" => "test"],
        ["title" => "Matrix", "release_date" => 1999, "summary" => "test"],
        ["title" => "Tenet", "release_date" => 2020, "summary" => "test"],
    ];

    return $movies;
}

function getMovieByIndex(int $index): array
{
    $movies = getMovies();

    return $movies[$index];
}
