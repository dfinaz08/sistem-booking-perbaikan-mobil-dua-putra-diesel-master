<?php

Route::get('/create-password', function () {
    return bcrypt('password');
});
