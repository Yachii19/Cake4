<?php
// src/Model/Table/ArticlesTable.php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Utility\Text;
use Cake\Event\EventInterface;
use Cake\Validation\Validator;

class ArticlesTable extends Table
{
    public function initialize(array $config): void
    {
        $this->addBehavior('Timestamp');
    }

    public function beforeSave(EventInterface $event, $entity, $options)
    {
        if ($entity->isNew() && !$entity->slug) {
            $sluggedTitle = Text::slug($entity->title);

            $entity->slug = substr($sluggedTitle, 0, 191);
        }
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('title', 'Please enter a title')
            ->minLength('title', 10, 'Title must be at least 10 characters long')
            ->maxLength('title', 255, 'Title cannot exceed 255 characters')

            ->notEmptyString('body', 'Please enter a body text')
            ->minLength('body', 10, 'Body must be at least 10 characters long');

        return $validator;
    }
}