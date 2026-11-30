<?php

namespace App\View\Ride;

class QueryDialog
	{
	public function __construct(
		private readonly \App\View\Page $page,
		private bool $showDates = true,
		private bool $showDistance = true,
		private bool $showTextSearch = true,
		private bool $showStartLocation = true,
		private bool $showCategory = true
	)
		{
		}

	/**
	 * @param array<string,string> $parameters
	 */
	public function getDateRangeModal(\PHPFUI\HTML5Element $modalLink, array $parameters, string $name, string $buttonName = '') : \PHPFUI\Reveal
		{
		$modal = new \PHPFUI\Reveal($this->page, $modalLink);
		$form = new \PHPFUI\Form($this->page);
		$form->setAreYouSure(false);
		$form->setAttribute('method', 'get');
		$fieldSet = new \PHPFUI\FieldSet($name);

		if (empty($buttonName))
			{
			$buttonName = $name;
			}

		$end = \App\Tools\Date::today();
		$start = $end - 30;

		$min = $max = '';

		if (! empty($parameters['minDistance']))
			{
			$min = $parameters['minDistance'];
			}

		if (! empty($parameters['maxDistance']))
			{
			$max = $parameters['maxDistance'];
			}

		if (! empty($parameters['start']))
			{
			$start = \App\Tools\Date::fromString($parameters['start']);
			}

		if (! empty($parameters['end']))
			{
			$end = \App\Tools\Date::fromString($parameters['end']);
			}

		if ($this->showDates)
			{
			$multiColumn = new \PHPFUI\MultiColumn();
			$multiColumn->add(new \PHPFUI\Input\Date($this->page, 'start', 'Start Date', \App\Tools\Date::toString($start)));
			$multiColumn->add(new \PHPFUI\Input\Date($this->page, 'end', 'End Date', \App\Tools\Date::toString($end)));
			$fieldSet->add($multiColumn);
			}

		if ($this->showDistance)
			{
			$multiColumn = new \PHPFUI\MultiColumn();
			$minDistance = new \PHPFUI\Input\Number('minDistance', 'Minimum Distance', $min);
			$minDistance->addAttribute('max', (string)999)->addAttribute('min', (string)0);
			$multiColumn->add($minDistance);

			$maxDistance = new \PHPFUI\Input\Number('maxDistance', 'Maximum Distance', $max);
			$maxDistance->addAttribute('max', (string)999)->addAttribute('min', (string)0);
			$multiColumn->add($maxDistance);
			$fieldSet->add($multiColumn);
			}

		if ($this->showTextSearch)
			{
			$multiColumn = new \PHPFUI\MultiColumn();
			$multiColumn->add(new \PHPFUI\Input\Text('title', 'Phrase in Title', $parameters['title'] ?? ''));
			$multiColumn->add(new \PHPFUI\Input\Text('description', 'Phrase in Description', $parameters['description'] ?? ''));
			$fieldSet->add($multiColumn);
			}

		if ($this->showStartLocation)
			{
			$startLocationView = new \App\View\StartLocation($this->page);
			$location = (int)($parameters['startLocationId'] ?? 0);
			$fieldSet->add($startLocationView->getEditControl($location, 'startLocationId', 'Limit to Start Location'));
			}

		if ($this->showCategory)
			{
			$categories = $parameters['categories'] ?? [];
			$multiPicker = new \App\UI\MultiCategoryPicker('categories', 'Limit to Categories', $categories);
			$multiPicker->setColumns(2);
			$fieldSet->add($multiPicker);
			}

		$form->add($fieldSet);
		$submit = new \PHPFUI\Submit($buttonName);
		$form->add($modal->getButtonAndCancel($submit));
		$modal->add($form);

		return $modal;
		}
	}
