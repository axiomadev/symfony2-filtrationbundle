<?php

namespace Axioma\FiltrationBundle\Form\Type;

use Axioma\FiltrationBundle\Sorting\SortingItemCollection;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormEvent;

/**
 * Class SortingType
 * @package Axioma\FiltrationBundle\Form\Type
 */
class SortingType extends AbstractType
{
    /**
     * {@inheritDoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
            /** @var \Axioma\FiltrationBundle\Sorting\SortingItemCollection $sortingItemCollection */
            $sortingItemCollection = $event->getData();
            $form = $event->getForm();

            if (!$sortingItemCollection || !($sortingItemCollection instanceof SortingItemCollection)) {
                return;
            }

            $choices = array();

            foreach ($sortingItemCollection->getItems() as $item) {
                $choices[$item->getName()] = $item->getTitle();
            }

            $form->add('selectedItemName', ChoiceType::class, array(
                'label'        => 'Сортировать по:',
                'choices'      => $choices,
                'by_reference' => false,
                'required'     => false,
                'empty_data'  => false,
            ));
        });
    }

    /**
     * {@inheritDoc}
     */
    public function getBlockPrefix()
    {
        return 'axioma_sort';
    }

    /**
     * {@inheritDoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'data_class'      => 'Axioma\FiltrationBundle\Sorting\SortingItemCollection',
            'method'          => 'get',
            'csrf_protection' => false,
            'attr'            => array(
                'class' => 'keep-custom-parameters submit-on-change',
            ),
        ));
    }
}
