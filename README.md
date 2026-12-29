HOUNAKEY Ebenezer -22433352







# Student Academic Record

## How to run (PHP 8.1 or later)

    php index.php

## Difference between private and readonly

`private` controls **who** can use a property: only code inside the class. The
class itself can still change it as often as it likes.

`readonly` controls **how many times** a property can be written: it is set once
and cannot be changed afterwards, not even by the class.

## Why $studentId is public readonly while $name and $scores are private

A student ID is not secret and never changes, so outside code may read it
directly, and `readonly` stops anyone from changing it. No getter is needed.

`$name` and `$scores` must be able to change, so they cannot be `readonly`.
They are `private` so that every change goes through a method that checks it:
`setName()` rejects empty names, and `addScore()` rejects bad course codes, bad
scores and duplicates.





Ai tools was used to understand eacconceptand verify if each questions was answered  accurately 