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
     * Sets linked items.
     *
     * @param array $linkedItems
     *
     * @throws \Exception
     * @return static
     */
    public function setLinkedItems(array $linkedItems = array())
    {
        foreach ($linkedItems as $k => $linkedItem) {
            if (!($linkedItem instanceof AbstractBaseSortingItem)) {
                throw new \Exception();
            }

            $linkedItems[$k] = $this->prepareLinkedItem($linkedItem);
        }

        $this->linkedItems = $linkedItems;

        return $this;
    }

    /**
     * Gets linked items.
     *
     * @return array
     */
    public function getLinkedItems()
    {
        return $this->linkedItems;
    }

    /**
     * Adds linked item.
     *
     * @param AbstractBaseSortingItem $item
     *
     * @return static
     */
    public function addLinkedItem(AbstractBaseSortingItem $item)
    {
        $this->linkedItems[] = $this->prepareLinkedItem($item);

        return $this;
    }

    /**
     * Checks if the sorting item has any linked items.
     *
     * @return bool
     */
    public function hasLinkedItems()
    {
        return count($this->linkedItems) > 0;
    }

    /**
     * Prepares linked item with default values.
     *
     * @param AbstractBaseSortingItem $item
     *
     * @return AbstractBaseSortingItem
     */
    private function prepareLinkedItem(AbstractBaseSortingItem $item)
    {
        if ($item->getDirection() === null) {
            $item->setDirection($this->getDirection());
        }

        if ($item->getName() === null) {
            $item->setName($this->getName());
        }

        return $item;
    }
    /**
     * {@inheritDoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
            /** @var \Axioma\FiltrationBundle\Sorting\SortingItemCollection $sortingItemCollection */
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
        return 'axioma_sort';
    }

    /**
     * {@inheritDoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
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