<?php

namespace App\Controller\Admin;

use App\Entity\Cours;
use App\Enum\Difficulte;
use App\Enum\Langage;
use App\Enum\Niveau;
use App\Form\ReponseType;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

class CoursCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Cours::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield ChoiceField::new('langage', 'Langage')->setChoices(Langage::cases());
        yield ChoiceField::new('niveau', 'Niveau')->setChoices(Niveau::cases());
        yield ChoiceField::new('difficulte', 'Difficulté')->setChoices(Difficulte::cases());
        yield IntegerField::new('duree', 'Durée (minutes)');
        yield TextareaField::new('question', 'Question');
        yield CollectionField::new('reponses', 'Réponses')
            ->setEntryType(ReponseType::class)
            ->setEntryIsComplex()
            ->renderExpanded()
            ->setEntryToStringMethod(self::formatReponse(...))
            ->formatValue(static fn (?array $reponses): string => implode(', ', array_map(self::formatReponse(...), $reponses ?? [])))
            ->setHelp('Cochez « Valide » sur la bonne réponse (une seule).');
    }

    /** @param array{texte: string, valide: bool}|null $reponse */
    private static function formatReponse(?array $reponse): string
    {
        return null === $reponse ? '' : $reponse['texte'].($reponse['valide'] ? ' ✓' : '');
    }
}
