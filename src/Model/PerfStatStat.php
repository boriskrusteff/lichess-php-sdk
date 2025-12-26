<?php
/**
 * PerfStatStat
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
 * PerfStatStat Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class PerfStatStat implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'PerfStat_stat';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'highest' => '\Lichess\Model\PerfStatStatHighest',
        'lowest' => '\Lichess\Model\PerfStatStatHighest',
        'best_wins' => '\Lichess\Model\PerfStatStatBestWins',
        'worst_losses' => '\Lichess\Model\PerfStatStatBestWins',
        'count' => '\Lichess\Model\PerfStatStatCount',
        'result_streak' => '\Lichess\Model\PerfStatStatResultStreak',
        'play_streak' => '\Lichess\Model\PerfStatStatPlayStreak'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'highest' => null,
        'lowest' => null,
        'best_wins' => null,
        'worst_losses' => null,
        'count' => null,
        'result_streak' => null,
        'play_streak' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'highest' => false,
        'lowest' => false,
        'best_wins' => false,
        'worst_losses' => false,
        'count' => false,
        'result_streak' => false,
        'play_streak' => false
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
        'highest' => 'highest',
        'lowest' => 'lowest',
        'best_wins' => 'bestWins',
        'worst_losses' => 'worstLosses',
        'count' => 'count',
        'result_streak' => 'resultStreak',
        'play_streak' => 'playStreak'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'highest' => 'setHighest',
        'lowest' => 'setLowest',
        'best_wins' => 'setBestWins',
        'worst_losses' => 'setWorstLosses',
        'count' => 'setCount',
        'result_streak' => 'setResultStreak',
        'play_streak' => 'setPlayStreak'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'highest' => 'getHighest',
        'lowest' => 'getLowest',
        'best_wins' => 'getBestWins',
        'worst_losses' => 'getWorstLosses',
        'count' => 'getCount',
        'result_streak' => 'getResultStreak',
        'play_streak' => 'getPlayStreak'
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
        $this->setIfExists('highest', $data ?? [], null);
        $this->setIfExists('lowest', $data ?? [], null);
        $this->setIfExists('best_wins', $data ?? [], null);
        $this->setIfExists('worst_losses', $data ?? [], null);
        $this->setIfExists('count', $data ?? [], null);
        $this->setIfExists('result_streak', $data ?? [], null);
        $this->setIfExists('play_streak', $data ?? [], null);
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

        if ($this->container['best_wins'] === null) {
            $invalidProperties[] = "'best_wins' can't be null";
        }
        if ($this->container['worst_losses'] === null) {
            $invalidProperties[] = "'worst_losses' can't be null";
        }
        if ($this->container['count'] === null) {
            $invalidProperties[] = "'count' can't be null";
        }
        if ($this->container['result_streak'] === null) {
            $invalidProperties[] = "'result_streak' can't be null";
        }
        if ($this->container['play_streak'] === null) {
            $invalidProperties[] = "'play_streak' can't be null";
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
     * Gets highest
     *
     * @return \Lichess\Model\PerfStatStatHighest|null
     */
    public function getHighest()
    {
        return $this->container['highest'];
    }

    /**
     * Sets highest
     *
     * @param \Lichess\Model\PerfStatStatHighest|null $highest highest
     *
     * @return self
     */
    public function setHighest($highest)
    {
        if (is_null($highest)) {
            throw new \InvalidArgumentException('non-nullable highest cannot be null');
        }
        $this->container['highest'] = $highest;

        return $this;
    }

    /**
     * Gets lowest
     *
     * @return \Lichess\Model\PerfStatStatHighest|null
     */
    public function getLowest()
    {
        return $this->container['lowest'];
    }

    /**
     * Sets lowest
     *
     * @param \Lichess\Model\PerfStatStatHighest|null $lowest lowest
     *
     * @return self
     */
    public function setLowest($lowest)
    {
        if (is_null($lowest)) {
            throw new \InvalidArgumentException('non-nullable lowest cannot be null');
        }
        $this->container['lowest'] = $lowest;

        return $this;
    }

    /**
     * Gets best_wins
     *
     * @return \Lichess\Model\PerfStatStatBestWins
     */
    public function getBestWins()
    {
        return $this->container['best_wins'];
    }

    /**
     * Sets best_wins
     *
     * @param \Lichess\Model\PerfStatStatBestWins $best_wins best_wins
     *
     * @return self
     */
    public function setBestWins($best_wins)
    {
        if (is_null($best_wins)) {
            throw new \InvalidArgumentException('non-nullable best_wins cannot be null');
        }
        $this->container['best_wins'] = $best_wins;

        return $this;
    }

    /**
     * Gets worst_losses
     *
     * @return \Lichess\Model\PerfStatStatBestWins
     */
    public function getWorstLosses()
    {
        return $this->container['worst_losses'];
    }

    /**
     * Sets worst_losses
     *
     * @param \Lichess\Model\PerfStatStatBestWins $worst_losses worst_losses
     *
     * @return self
     */
    public function setWorstLosses($worst_losses)
    {
        if (is_null($worst_losses)) {
            throw new \InvalidArgumentException('non-nullable worst_losses cannot be null');
        }
        $this->container['worst_losses'] = $worst_losses;

        return $this;
    }

    /**
     * Gets count
     *
     * @return \Lichess\Model\PerfStatStatCount
     */
    public function getCount()
    {
        return $this->container['count'];
    }

    /**
     * Sets count
     *
     * @param \Lichess\Model\PerfStatStatCount $count count
     *
     * @return self
     */
    public function setCount($count)
    {
        if (is_null($count)) {
            throw new \InvalidArgumentException('non-nullable count cannot be null');
        }
        $this->container['count'] = $count;

        return $this;
    }

    /**
     * Gets result_streak
     *
     * @return \Lichess\Model\PerfStatStatResultStreak
     */
    public function getResultStreak()
    {
        return $this->container['result_streak'];
    }

    /**
     * Sets result_streak
     *
     * @param \Lichess\Model\PerfStatStatResultStreak $result_streak result_streak
     *
     * @return self
     */
    public function setResultStreak($result_streak)
    {
        if (is_null($result_streak)) {
            throw new \InvalidArgumentException('non-nullable result_streak cannot be null');
        }
        $this->container['result_streak'] = $result_streak;

        return $this;
    }

    /**
     * Gets play_streak
     *
     * @return \Lichess\Model\PerfStatStatPlayStreak
     */
    public function getPlayStreak()
    {
        return $this->container['play_streak'];
    }

    /**
     * Sets play_streak
     *
     * @param \Lichess\Model\PerfStatStatPlayStreak $play_streak play_streak
     *
     * @return self
     */
    public function setPlayStreak($play_streak)
    {
        if (is_null($play_streak)) {
            throw new \InvalidArgumentException('non-nullable play_streak cannot be null');
        }
        $this->container['play_streak'] = $play_streak;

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


