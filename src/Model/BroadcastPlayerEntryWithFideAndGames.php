<?php
/**
 * BroadcastPlayerEntryWithFideAndGames
 *
 * PHP version 8.1
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/**
 * Lichess.org API reference
 *
 * # Introduction Welcome to the reference for the Lichess API! Lichess is free/libre, open-source chess server powered by volunteers and donations. - Get help in the [Lichess Discord channel](https://discord.gg/lichess) - API demo app with OAuth2 login and gameplay: [source](https://github.com/lichess-org/api-demo) / [demo](https://lichess-org.github.io/api-demo/) - API UI app with OAuth2 login and endpoint forms: [source](https://github.com/lichess-org/api-ui) / [website](https://lichess.org/api/ui) - [Contribute to this documentation on Github](https://github.com/lichess-org/api) - Check out [Lichess widgets to embed in your website](https://lichess.org/developers) - [Download all Lichess rated games](https://database.lichess.org/) - [Download all Lichess puzzles with themes, ratings and votes](https://database.lichess.org/#puzzles) - [Download all evaluated positions](https://database.lichess.org/#evals)  ## Endpoint All requests go to `https://lichess.org` (unless otherwise specified).  ## Clients - [Python general API](https://github.com/lichess-org/berserk) - [MicroPython general API](https://github.com/mkomon/uberserk) - [Python general API - async](https://pypi.org/project/async-lichess-sdk) - [Python Lichess Bot](https://github.com/lichess-bot-devs/lichess-bot) - [Python Board API for Certabo](https://github.com/haklein/certabo-lichess) - [Java general API](https://github.com/tors42/chariot) - [JavaScript & TypeScript general API](https://github.com/devjiwonchoi/equine) - [LichessNET - C# API Wrapper](https://github.com/Rabergsel/LichessNET) - [.NET general API](https://github.com/Dblike/LichessSharp)  ## Rate limiting All requests are rate limited using various strategies, to ensure the API remains responsive for everyone. Only make one request at a time. If you receive an HTTP response with a [429 status](https://en.wikipedia.org/wiki/List_of_HTTP_status_codes#429), please wait a full minute before resuming API usage.  ## Streaming with ND-JSON Some API endpoints stream their responses as [Newline Delimited JSON a.k.a. **nd-json**](https://github.com/ndjson/ndjson-spec), with one JSON object per line.  Here's a [JavaScript utility function](https://gist.github.com/ornicar/a097406810939cf7be1df8ea30e94f3e) to help reading NDJSON streamed responses.  ## Authentication ### Which authentication method is right for me? [Read about the Lichess API authentication methods and code examples](https://github.com/lichess-org/api/blob/master/example/README.md)  ### Personal Access Token Personal API access tokens allow you to quickly interact with Lichess API without going through an OAuth flow. - [Generate a personal access token](https://lichess.org/account/oauth/token) - `curl https://lichess.org/api/account -H \"Authorization: Bearer {token}\"` - [NodeJS example](https://github.com/lichess-org/api/tree/master/example/oauth-personal-token)  ### Token Security - Keep your tokens secret. Do not share them in public repositories or public forums. - Your tokens can be used to make your account perform arbitrary actions (within the limits of the tokens' scope). You remain responsible for all activities on your account. - Do not hardcode tokens in your application's code. Use environment variables or a secure storage and ensure they are not shipped/exposed to users. Be especially careful that they are not included in frontend bundles or apps that are shipped to users. - If you suspect a token has been compromised, revoke it immediately.  To see your active tokens or revoke them, see [your Personal API access tokens](https://lichess.org/account/oauth/token).  ### Authorization Code Flow with PKCE The authorization code flow with PKCE allows your users to **login with Lichess**. Lichess supports unregistered and public clients (no client authentication, choose any unique client id). The only accepted code challenge method is `S256`. Access tokens are long-lived (expect one year), unless they are revoked. Refresh tokens are not supported.  See the [documentation for the OAuth endpoints](#tag/OAuth) or the [PKCE RFC](https://datatracker.ietf.org/doc/html/rfc7636#section-4) for a precise protocol description.  - [Demo app](https://lichess-org.github.io/api-demo/) - [Minimal client-side example](https://github.com/lichess-org/api/tree/master/example/oauth-app) - [Flask/Python example](https://github.com/lakinwecker/lichess-oauth-flask) - [Java example](https://github.com/tors42/lichess-oauth-pkce-app) - [NodeJS Passport strategy to login with Lichess OAuth2](https://www.npmjs.com/package/passport-lichess)  #### Real life examples - [PyChess](https://github.com/gbtami/pychess-variants) ([source code](https://github.com/gbtami/pychess-variants)) - [Lichess4545](https://www.lichess4545.com/) ([source code](https://github.com/cyanfish/heltour)) - [English Chess Federation](https://ecf.octoknight.com/) - [Rotherham Online Chess](https://rotherhamonlinechess.azurewebsites.net/tournaments)  ### Token format Access tokens and authorization codes match `^[A-Za-z0-9_]+$`. The length of tokens can be increased without notice. Make sure your application can handle at least 512 characters. By convention tokens have a recognizable prefix, but do not rely on this.
 *
 * The version of the OpenAPI document: 2.0.110
 * Contact: contact@lichess.org
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.18.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Lichess\Model;

use \ArrayAccess;
use \Lichess\ObjectSerializer;

/**
 * BroadcastPlayerEntryWithFideAndGames Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class BroadcastPlayerEntryWithFideAndGames implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'BroadcastPlayerEntryWithFideAndGames';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'name' => 'string',
        'title' => '\Lichess\Model\Title',
        'rating' => 'int',
        'fide_id' => 'int',
        'team' => 'string',
        'fed' => 'string',
        'score' => 'float',
        'played' => 'int',
        'rating_diff' => 'int',
        'performance' => 'int',
        'tiebreaks' => '\Lichess\Model\BroadcastPlayerTiebreak[]',
        'rank' => 'int',
        'fide' => '\Lichess\Model\BroadcastPlayerEntryWithFideAndGamesAllOfFide',
        'games' => '\Lichess\Model\BroadcastGameEntry[]'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'name' => null,
        'title' => null,
        'rating' => null,
        'fide_id' => null,
        'team' => null,
        'fed' => null,
        'score' => null,
        'played' => null,
        'rating_diff' => null,
        'performance' => null,
        'tiebreaks' => null,
        'rank' => null,
        'fide' => null,
        'games' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'name' => false,
        'title' => false,
        'rating' => false,
        'fide_id' => false,
        'team' => false,
        'fed' => false,
        'score' => false,
        'played' => false,
        'rating_diff' => false,
        'performance' => false,
        'tiebreaks' => false,
        'rank' => false,
        'fide' => false,
        'games' => false
    ];

    /**
      * If a nullable field gets set to null, insert it here
      *
      * @var boolean[]
      */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'name' => 'name',
        'title' => 'title',
        'rating' => 'rating',
        'fide_id' => 'fideId',
        'team' => 'team',
        'fed' => 'fed',
        'score' => 'score',
        'played' => 'played',
        'rating_diff' => 'ratingDiff',
        'performance' => 'performance',
        'tiebreaks' => 'tiebreaks',
        'rank' => 'rank',
        'fide' => 'fide',
        'games' => 'games'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'name' => 'setName',
        'title' => 'setTitle',
        'rating' => 'setRating',
        'fide_id' => 'setFideId',
        'team' => 'setTeam',
        'fed' => 'setFed',
        'score' => 'setScore',
        'played' => 'setPlayed',
        'rating_diff' => 'setRatingDiff',
        'performance' => 'setPerformance',
        'tiebreaks' => 'setTiebreaks',
        'rank' => 'setRank',
        'fide' => 'setFide',
        'games' => 'setGames'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'name' => 'getName',
        'title' => 'getTitle',
        'rating' => 'getRating',
        'fide_id' => 'getFideId',
        'team' => 'getTeam',
        'fed' => 'getFed',
        'score' => 'getScore',
        'played' => 'getPlayed',
        'rating_diff' => 'getRatingDiff',
        'performance' => 'getPerformance',
        'tiebreaks' => 'getTiebreaks',
        'rank' => 'getRank',
        'fide' => 'getFide',
        'games' => 'getGames'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }


    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('name', $data ?? [], null);
        $this->setIfExists('title', $data ?? [], null);
        $this->setIfExists('rating', $data ?? [], null);
        $this->setIfExists('fide_id', $data ?? [], null);
        $this->setIfExists('team', $data ?? [], null);
        $this->setIfExists('fed', $data ?? [], null);
        $this->setIfExists('score', $data ?? [], null);
        $this->setIfExists('played', $data ?? [], null);
        $this->setIfExists('rating_diff', $data ?? [], null);
        $this->setIfExists('performance', $data ?? [], null);
        $this->setIfExists('tiebreaks', $data ?? [], null);
        $this->setIfExists('rank', $data ?? [], null);
        $this->setIfExists('fide', $data ?? [], null);
        $this->setIfExists('games', $data ?? [], null);
    }

    /**
    * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
    * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
    * $this->openAPINullablesSetToNull array
    *
    * @param string $variableName
    * @param array  $fields
    * @param mixed  $defaultValue
    */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        if ($this->container['name'] === null) {
            $invalidProperties[] = "'name' can't be null";
        }
        if (!is_null($this->container['tiebreaks']) && (count($this->container['tiebreaks']) > 5)) {
            $invalidProperties[] = "invalid value for 'tiebreaks', number of items must be less than or equal to 5.";
        }

        if (!is_null($this->container['rank']) && ($this->container['rank'] < 1)) {
            $invalidProperties[] = "invalid value for 'rank', must be bigger than or equal to 1.";
        }

        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets name
     *
     * @return string
     */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
     * Sets name
     *
     * @param string $name name
     *
     * @return self
     */
    public function setName($name)
    {
        if (is_null($name)) {
            throw new \InvalidArgumentException('non-nullable name cannot be null');
        }
        $this->container['name'] = $name;

        return $this;
    }

    /**
     * Gets title
     *
     * @return \Lichess\Model\Title|null
     */
    public function getTitle()
    {
        return $this->container['title'];
    }

    /**
     * Sets title
     *
     * @param \Lichess\Model\Title|null $title title
     *
     * @return self
     */
    public function setTitle($title)
    {
        if (is_null($title)) {
            throw new \InvalidArgumentException('non-nullable title cannot be null');
        }
        $this->container['title'] = $title;

        return $this;
    }

    /**
     * Gets rating
     *
     * @return int|null
     */
    public function getRating()
    {
        return $this->container['rating'];
    }

    /**
     * Sets rating
     *
     * @param int|null $rating rating
     *
     * @return self
     */
    public function setRating($rating)
    {
        if (is_null($rating)) {
            throw new \InvalidArgumentException('non-nullable rating cannot be null');
        }
        $this->container['rating'] = $rating;

        return $this;
    }

    /**
     * Gets fide_id
     *
     * @return int|null
     */
    public function getFideId()
    {
        return $this->container['fide_id'];
    }

    /**
     * Sets fide_id
     *
     * @param int|null $fide_id fide_id
     *
     * @return self
     */
    public function setFideId($fide_id)
    {
        if (is_null($fide_id)) {
            throw new \InvalidArgumentException('non-nullable fide_id cannot be null');
        }
        $this->container['fide_id'] = $fide_id;

        return $this;
    }

    /**
     * Gets team
     *
     * @return string|null
     */
    public function getTeam()
    {
        return $this->container['team'];
    }

    /**
     * Sets team
     *
     * @param string|null $team team
     *
     * @return self
     */
    public function setTeam($team)
    {
        if (is_null($team)) {
            throw new \InvalidArgumentException('non-nullable team cannot be null');
        }
        $this->container['team'] = $team;

        return $this;
    }

    /**
     * Gets fed
     *
     * @return string|null
     */
    public function getFed()
    {
        return $this->container['fed'];
    }

    /**
     * Sets fed
     *
     * @param string|null $fed fed
     *
     * @return self
     */
    public function setFed($fed)
    {
        if (is_null($fed)) {
            throw new \InvalidArgumentException('non-nullable fed cannot be null');
        }
        $this->container['fed'] = $fed;

        return $this;
    }

    /**
     * Gets score
     *
     * @return float|null
     */
    public function getScore()
    {
        return $this->container['score'];
    }

    /**
     * Sets score
     *
     * @param float|null $score score
     *
     * @return self
     */
    public function setScore($score)
    {
        if (is_null($score)) {
            throw new \InvalidArgumentException('non-nullable score cannot be null');
        }
        $this->container['score'] = $score;

        return $this;
    }

    /**
     * Gets played
     *
     * @return int|null
     */
    public function getPlayed()
    {
        return $this->container['played'];
    }

    /**
     * Sets played
     *
     * @param int|null $played played
     *
     * @return self
     */
    public function setPlayed($played)
    {
        if (is_null($played)) {
            throw new \InvalidArgumentException('non-nullable played cannot be null');
        }
        $this->container['played'] = $played;

        return $this;
    }

    /**
     * Gets rating_diff
     *
     * @return int|null
     */
    public function getRatingDiff()
    {
        return $this->container['rating_diff'];
    }

    /**
     * Sets rating_diff
     *
     * @param int|null $rating_diff rating_diff
     *
     * @return self
     */
    public function setRatingDiff($rating_diff)
    {
        if (is_null($rating_diff)) {
            throw new \InvalidArgumentException('non-nullable rating_diff cannot be null');
        }
        $this->container['rating_diff'] = $rating_diff;

        return $this;
    }

    /**
     * Gets performance
     *
     * @return int|null
     */
    public function getPerformance()
    {
        return $this->container['performance'];
    }

    /**
     * Sets performance
     *
     * @param int|null $performance performance
     *
     * @return self
     */
    public function setPerformance($performance)
    {
        if (is_null($performance)) {
            throw new \InvalidArgumentException('non-nullable performance cannot be null');
        }
        $this->container['performance'] = $performance;

        return $this;
    }

    /**
     * Gets tiebreaks
     *
     * @return \Lichess\Model\BroadcastPlayerTiebreak[]|null
     */
    public function getTiebreaks()
    {
        return $this->container['tiebreaks'];
    }

    /**
     * Sets tiebreaks
     *
     * @param \Lichess\Model\BroadcastPlayerTiebreak[]|null $tiebreaks tiebreaks
     *
     * @return self
     */
    public function setTiebreaks($tiebreaks)
    {
        if (is_null($tiebreaks)) {
            throw new \InvalidArgumentException('non-nullable tiebreaks cannot be null');
        }

        if ((count($tiebreaks) > 5)) {
            throw new \InvalidArgumentException('invalid value for $tiebreaks when calling BroadcastPlayerEntryWithFideAndGames., number of items must be less than or equal to 5.');
        }
        $this->container['tiebreaks'] = $tiebreaks;

        return $this;
    }

    /**
     * Gets rank
     *
     * @return int|null
     */
    public function getRank()
    {
        return $this->container['rank'];
    }

    /**
     * Sets rank
     *
     * @param int|null $rank rank
     *
     * @return self
     */
    public function setRank($rank)
    {
        if (is_null($rank)) {
            throw new \InvalidArgumentException('non-nullable rank cannot be null');
        }

        if (($rank < 1)) {
            throw new \InvalidArgumentException('invalid value for $rank when calling BroadcastPlayerEntryWithFideAndGames., must be bigger than or equal to 1.');
        }

        $this->container['rank'] = $rank;

        return $this;
    }

    /**
     * Gets fide
     *
     * @return \Lichess\Model\BroadcastPlayerEntryWithFideAndGamesAllOfFide|null
     */
    public function getFide()
    {
        return $this->container['fide'];
    }

    /**
     * Sets fide
     *
     * @param \Lichess\Model\BroadcastPlayerEntryWithFideAndGamesAllOfFide|null $fide fide
     *
     * @return self
     */
    public function setFide($fide)
    {
        if (is_null($fide)) {
            throw new \InvalidArgumentException('non-nullable fide cannot be null');
        }
        $this->container['fide'] = $fide;

        return $this;
    }

    /**
     * Gets games
     *
     * @return \Lichess\Model\BroadcastGameEntry[]|null
     */
    public function getGames()
    {
        return $this->container['games'];
    }

    /**
     * Sets games
     *
     * @param \Lichess\Model\BroadcastGameEntry[]|null $games List of games played by the player in the broadcast tournament
     *
     * @return self
     */
    public function setGames($games)
    {
        if (is_null($games)) {
            throw new \InvalidArgumentException('non-nullable games cannot be null');
        }
        $this->container['games'] = $games;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer|string $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet(mixed $offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


