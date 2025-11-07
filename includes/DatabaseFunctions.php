<?php
function getJoke($pdo, $id) {
    $parameter = ['id' => $id];
    $query = query($pdo, 'SELECT * FROM joke WHERE id = :id', $parameter);
    return $query->fetch();
}

function allAuthors($pdo) {
    $query = query($pdo, 'SELECT * FROM author');
    return $query->fetchAll();
}

function allJokes($pdo) {
    $sql = 'SELECT joke.id, joketext, `name`, email, categoryName FROM joke
            INNER JOIN author ON authorid = author.id
            INNER JOIN category ON categoryid = category.id';
    $query = query($pdo, $sql);
    return $query->fetchAll();
}

function allCategories($pdo) {
    $query = query($pdo, 'SELECT * FROM category');
    return $query->fetchAll();
}

function insertJoke($pdo, $joketext, $authorid, $categoryid) {
    $query = 'INSERT INTO joke (joketext, jokedate, authorid, categoryid)
              VALUES (:joketext, CURDATE(), :authorid, :categoryid)';
    $parameters = ['joketext' => $joketext, 'authorid' => $authorid, 'categoryid' => $categoryid];
    query($pdo, $query, $parameters);
}

function deleteJoke($pdo, $jokeId) {
    $query = 'DELETE FROM joke WHERE id = :id';
    $parameters = ['id' => $jokeId];
    query($pdo, $query, $parameters);
}
function updateJoke($pdo, $jokeId, $joketext) {
    $query = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
    $parameters = ['joketext' => $joketext, 'id' => $jokeId];
    query($pdo, $query, $parameters);
}

function query($pdo, $sql, $parameters = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameters);
    return $stmt;
}

function totalJokes($pdo) {
    $query = query($pdo, 'SELECT COUNT(*) FROM joke');
    $row = $query->fetch();
    return $row[0];
}