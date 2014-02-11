<?php

namespace Axioma\FiltrationBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormEvent;

class SortingType extends AbstractType
{
    /**
     * {@inheritDoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function(FormEvent $event){
            /** @var \AbcAgro\CoreBundle\Sorting\SortingItemCollection $sortingItemCollection */
            $sortingItemCollection = $event->getData();
            $form = $event->getForm();

            if (!$sortingItemCollection) {
                return;
            }

            $choices = array();
            foreach ($sortingItemCollection->getItems() as $item) {
                $choices[$item->getName()] = $item->getTitle();
            }

            $form->add('selectedItemName', 'choice', array(
                'label'        => 'Сортировать по:',
                'choices'      => $choices,
                'by_reference' => false,
                'required'     => false,
                'empty_value'  => false,
            ));
        });
    }

    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return 'core_sorting';
    }

    /**
     * {@inheritDoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
    {
        $resolver->setDefaults(array(
            'data_class'      => 'AbcAgro\CoreBundle\Sorting\SortingItemCollection',
            'method'          => 'get',
            'csrf_protection' => false,
            'attr'            => array(
                'class' => 'keep-custom-parameters submit-on-change',
            ),
        ));
    }
}